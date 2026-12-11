<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Painel\ContaRequest;
use App\Models\Banco;
use App\Models\Conta;
use App\Models\ContaTipo;
use App\Models\User;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class ContaController extends Controller
{
    public function index(Request $request)
    {
        // 1. Abordagem defensiva (Early Return): Se não tem permissão, barra logo de cara.
        if (!Gate::allows('visualizar_contas')) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');
            return redirect()->back();
        }

        // Define uma chave única na session para os filtros DESTA tela
        $sessionKey = 'filters_contas';

        // Cenário Especial: Usuário clicou explicitamente em "Limpar Filtros" (?clear=1 na URL)
        if ($request->has('clear')) {
            session()->forget($sessionKey);
            // Redireciona para a rota limpa sem o '?clear=1' ficar poluindo a URL
            return redirect()->route('painel.contas.index');
        }

        // Cenário de Submissão: Usuário enviou o formulário com novos filtros
        if ($request->anyFilled(['descricao', 'agencia', 'conta', 'conta_tipo_id', 'banco_id', 'active'])) {
            // Salva os filtros atuais na Session
            session([$sessionKey => $request->only(['descricao', 'agencia', 'conta', 'conta_tipo_id', 'banco_id', 'active'])]);
        }

        // Cenário de Navegação/Voltar: Entrou na tela sem filtros na URL, mas TEM histórico salvo
        if (empty($request->query()) && session()->has($sessionKey)) {
            // Restaura o estado redirecionando com os filtros salvos!
            return redirect()->route('painel.contas.index', session($sessionKey));
        }

        $filter = $request->except('_token');
        $contas = Conta::search($filter)->get();
        $bancos = Banco::orderBy('descricao')->get();
        $tipos = ContaTipo::orderBy('descricao')->get();
        $usuarios = User::orderBy('name')->get();

        return view('painel.conta.index', compact('contas', 'bancos', 'tipos', 'usuarios'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ContaRequest $request)
    {
        if (!Gate::any(['cadastrar_contas'])) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');
            return redirect()->back();
        }

        $data = $request->except('_token');

        $store = Conta::create($data);
        if ($store) {
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addSuccess('Cadastrado !');
            LogService::info(
                'STORE',
                'Registro Cadastrado.',
                $store,
                [
                    'novo' => $store->toArray()
                ]
            );
            Log::info(auth()->user()->name . ' - Cadastrou uma conta', ['Method' => __METHOD__, 'Data' => $data]);

            return redirect()->back();
        }

        sweetalert()->toast(true, 'top-end', false)
            ->timer(2500)
            ->showCloseButton(true)
            ->addError('Erro ao Cadastrar!');
        Log::error(auth()->user()->name . ' - Erro ao Cadastrar conta', ['Method' => __METHOD__, 'Data' => $data]);
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ContaRequest $request, $id)
    {
        // 1. Acesso Não Autorizado
        if (!Gate::allows('editar_contas')) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);

            LogService::warning(
                'UPDATE_UNAUTHORIZED',
                'Tentativa de atualização de conta sem permissão.',
                null,
                ['user_id' => auth()->id(), 'conta_id' => $id]
            );

            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');

            return redirect()->back();
        }

        $data = $request->except('_token', '_method');

        if (!isset($data['active'])) {
            $data['active'] = 0;
        }

        try {
            $conta = Conta::findOrFail($id);

            $temLancamentos = $conta->lancamentos()->count() > 0;
            if ($temLancamentos) {
                $saldoAtual = number_format((float) $conta->saldo_inicial, 2, ',', '.');
                $saldoNovo = $this->normalizarValorMonetario($data['saldo_inicial'] ?? null);

                if ($saldoNovo !== $saldoAtual) {
                    sweetalert()->toast(true, 'top-end', false)
                        ->timer(3000)
                        ->showCloseButton(true)
                        ->addWarning('O saldo inicial não pode ser alterado pois a conta possui lançamentos vinculados!');

                    LogService::warning(
                        'UPDATE_BLOCKED_SALDO_INICIAL',
                        'Tentativa de alterar saldo inicial de conta com lançamentos vinculados.',
                        $conta,
                        [
                            'lancamentos_count' => $conta->lancamentos()->count(),
                            'saldo_atual'       => $saldoAtual,
                            'saldo_novo'        => $saldoNovo,
                            'payload_tentado'   => $data,
                        ]
                    );

                    Log::warning(auth()->user()->name . ' - Tentou alterar saldo inicial de conta com lançamentos', ['Method' => __METHOD__, 'Data' => $data]);

                    return redirect()->back();
                }
            }

            $antes = $conta->toArray();

            $conta->update($data);
            $depois = $conta->fresh()->toArray();

            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addSuccess('Atualizado!');

            // Log no Banco de Dados com snapshot de 'antes' e 'depois'
            LogService::info(
                'UPDATE',
                'Registro atualizado.',
                $conta,
                [
                    'antes'  => $antes,
                    'depois' => $depois,
                ]
            );

            // Log em arquivo
            Log::info(auth()->user()->name . ' - Atualizou uma conta', ['Method' => __METHOD__, 'Data' => $data]);

            // Retorno mantendo o filtro persistido na sessão
            $sessionKey = 'filters_contas';
            if (session()->has($sessionKey)) {
                return redirect()->route('painel.contas.index', session($sessionKey));
            }

            return redirect()->back();

        } catch (\Throwable $e) {
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addError('Erro ao Atualizar!');

            // Log de Erro no Banco de Dados
            LogService::error(
                'UPDATE_ERROR',
                'Erro ao tentar atualizar a conta.',
                null,
                [
                    'conta_id'        => $id,
                    'payload_enviado' => $data,
                    'erro_mensagem'   => $e->getMessage(),
                ]
            );

            // Log em arquivo
            Log::error(auth()->user()->name . ' - Erro ao Atualizar uma Conta: ' . $e->getMessage(), [
                'Method'    => __METHOD__,
                'ContaID'   => $id,
                'Data'      => $data,
                'Exception' => $e
            ]);

            return redirect()->back();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // 1. Acesso Não Autorizado
        if (!Gate::allows('excluir_contas')) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);

            LogService::warning(
                'DESTROY_UNAUTHORIZED',
                'Tentativa de exclusão de conta sem permissão.',
                null,
                ['user_id' => auth()->id(), 'conta_id' => $id]
            );

            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');

            return redirect()->back();
        }

        try {
            $conta = Conta::findOrFail($id);

            // 2. Validação de Regra de Negócio: Bloqueia se houver vínculos
            if ($this->contaPossuiVinculos($conta)) {
                sweetalert()->toast(true, 'top-end', false)
                    ->timer(2500)
                    ->showCloseButton(true)
                    ->addWarning('Item não pode ser excluído pois possui lançamentos, extratos ou cartões vinculados!');

                LogService::warning(
                    'DESTROY_BLOCKED_HAS_VINCULOS',
                    'Tentou excluir uma conta com vínculos.',
                    $conta,
                    [
                        'lancamentos_count' => $conta->lancamentos()->count(),
                        'extratos_count'    => $conta->extratos()->count(),
                        'cartoes_count'     => $conta->cartoes()->count(),
                        'registro'          => $conta->toArray(),
                    ]
                );

                Log::warning(auth()->user()->name . ' - Tentou Excluir uma Conta com vínculos', ['Method' => __METHOD__, 'Data' => $id]);

                return redirect()->back();
            }

            // Guarda o snapshot do registro antes da exclusão física
            $registroExcluido = $conta->toArray();

            $conta->delete();

            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addSuccess('Excluído com Sucesso!');

            // Log de Sucesso no Banco de Dados
            LogService::info(
                'DESTROY',
                'Registro Excluído.',
                $conta,
                [
                    'registro' => $registroExcluido,
                ]
            );

            // Log em arquivo
            Log::info(auth()->user()->name . ' - Excluiu uma Conta', ['Method' => __METHOD__, 'Data' => $id]);

            // Retorno mantendo o filtro persistido na sessão
            $sessionKey = 'filters_contas';
            if (session()->has($sessionKey)) {
                return redirect()->route('painel.contas.index', session($sessionKey));
            }

            return redirect()->back();

        } catch (\Throwable $e) {
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addError('Erro ao Excluir!');

            // Log de Erro no Banco de Dados
            LogService::error(
                'DESTROY_ERROR',
                'Erro ao excluir conta.',
                null,
                [
                    'conta_id'      => $id,
                    'erro_mensagem' => $e->getMessage(),
                ]
            );

            // Log em arquivo
            Log::error(auth()->user()->name . ' - Erro ao Excluir Conta: ' . $e->getMessage(), [
                'Method'    => __METHOD__,
                'ContaId'   => $id,
                'Exception' => $e
            ]);

            return redirect()->back();
        }
    }

    /**
     * Verifica se a conta possui registros que impeçam sua alteração/exclusão.
     */
    private function contaPossuiVinculos(Conta $conta): bool
    {
        return $conta->lancamentos()->count() > 0
            || $conta->extratos()->count() > 0
            || $conta->cartoes()->count() > 0;
    }

    private function normalizarValorMonetario($valor): ?string
    {
        if ($valor === null) {
            return null;
        }

        $valor = trim((string) $valor);
        if ($valor === '') {
            return null;
        }

        if (str_contains($valor, ',')) {
            $valor = str_replace('.', '', $valor);
            $valor = str_replace(',', '.', $valor);
        }

        return number_format((float) $valor, 2, ',', '.');
    }
}
