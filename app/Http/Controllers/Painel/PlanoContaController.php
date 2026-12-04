<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Painel\PlanoContaRequest;
use App\Models\Operacao;
use App\Models\PlanoConta;
use App\Models\PlanoContaClassificacao;
use App\Models\PlanoContaTipo;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;


class PlanoContaController extends Controller
{
    public function index(Request $request)
    {
        // 1. Abordagem defensiva (Early Return): Se não tem permissão, barra logo de cara.
        if (!Gate::allows('visualizar_planos')) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');
            return redirect()->back();  
        }

        // Define uma chave única na session para os filtros DESTA tela
        $sessionKey = 'filters_planos';

        // Cenário Especial: Usuário clicou explicitamente em "Limpar Filtros" (?clear=1 na URL)
        if ($request->has('clear')) {
            session()->forget($sessionKey);
            // Redireciona para a rota limpa sem o '?clear=1' ficar poluindo a URL
            return redirect()->route('painel.plano-contas.index');
        }

        // Cenário de Submissão: Usuário enviou o formulário com novos filtros
        if ($request->anyFilled(['descricao', 'active'])) {
            // Salva os filtros atuais na Session
            session([$sessionKey => $request->only(['descricao', 'active'])]);
        }

        // Cenário de Navegação/Voltar: Entrou na tela sem filtros na URL, mas TEM histórico salvo
        if (empty($request->query()) && session()->has($sessionKey)) {
            // Restaura o estado redirecionando com os filtros salvos!
            return redirect()->route('painel.plano-contas.index', session($sessionKey));
        }

        $filter = $request->except('_token');
        $classificacoes = PlanoContaClassificacao::search($filter)->get();
        $operacoes = Operacao::orderBy('descricao')->get();
        $tipos = PlanoContaTipo::orderBy('descricao')->get();

        return view('painel.plano-conta.index', compact('classificacoes','operacoes','tipos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PlanoContaRequest $request)
    {
        if (!Gate::any(['cadastrar_planos'])) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');
            return redirect()->back();  
        }

        $data = $request->except('_token');

        $store = PlanoConta::create($data);
        if($store) {
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addSuccess('Cadastrado !');
            LogService::info(
                'STORE', /*acao*/ 
                'Registro Cadastrado.', /*descricao*/ 
                $store,
                [
                    'novo' => $store->toArray()
                ]
            );
            Log::info(auth()->user()->name . ' - Cadastrou uma  conta contábil', ['Method' => __METHOD__, 'Data' => $data]);

            return redirect()->back();
        }

        sweetalert()->toast(true, 'top-end', false)
            ->timer(2500)
            ->showCloseButton(true)
            ->addError('Erro ao Cadastrar!');
        Log::error(auth()->user()->name . ' - Erro ao Cadastrar conta contábil', ['Method' => __METHOD__, 'Data' => $data]);
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PlanoContaRequest $request, $id)
    {
        // 1. Acesso Não Autorizado
        if (!Gate::allows('editar_planos')) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);

            LogService::warning(
                'UPDATE_UNAUTHORIZED',
                'Tentativa de atualização de conta contábil sem permissão.',
                null,
                ['user_id' => auth()->id(), 'cargo_id' => $id]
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
            $conta = PlanoConta::findOrFail($id);

            // 2. Validação de Regra de Negócio: Bloqueia se houver lançamentos vinculados
            if ($conta->lancamentos()->count() > 0) {
                sweetalert()->toast(true, 'top-end', false)   
                    ->timer(2500)
                    ->showCloseButton(true)
                    ->addWarning('Item não pode ser atualizado lançamentos vinculados!');

                LogService::warning(
                    'UPDATE_BLOCKED_HAS_LANÇAMENTOS',
                    'Tentativa de atualizar uma conta contábil com lançamentos vinculados.',
                    $conta,
                    [
                        'lancamentos_count' => $conta->lancamentos()->count(),
                        'payload_tentado' => $data,
                    ]
                );

                Log::warning(auth()->user()->name . ' - Tentou Atualizar uma conta contábil com lançamentos vinculados', ['Method' => __METHOD__, 'Data' => $data]);

                return redirect()->back();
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
            Log::info(auth()->user()->name . ' - Atualizou uma conta contábil', ['Method' => __METHOD__, 'Data' => $data]);

            // Retorno mantendo o filtro persistido na sessão
            $sessionKey = 'filters_planos';
            if (session()->has($sessionKey)) {
                return redirect()->route('painel.plano-contas.index', session($sessionKey));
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
                'Erro ao tentar atualizar o cargo.',
                null,
                [
                    'cargo_id'        => $id,
                    'payload_enviado' => $data,
                    'erro_mensagem'   => $e->getMessage(),
                ]
            );

            // Log em arquivo
            Log::error(auth()->user()->name . ' - Erro ao Atualizar um Cargo: ' . $e->getMessage(), [
                'Method'    => __METHOD__, 
                'CargoID'   => $id,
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
        if (!Gate::allows('excluir_plano_contas')) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);

            LogService::warning(
                'DESTROY_UNAUTHORIZED',
                'Tentativa de exclusão de plano contas sem permissão.',
                null,
                ['user_id' => auth()->id(), 'cargo_id' => $id]
            );

            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');

            return redirect()->back();  
        }

        try {
            $plano = PlanoConta::findOrFail($id);

            // 2. Validação de Regra de Negócio: Bloqueia se houver lançamentos vinculados
            if ($plano->lancamentos()->count() > 0) {
                sweetalert()->toast(true, 'top-end', false)
                    ->timer(2500)
                    ->showCloseButton(true)
                    ->addWarning('Item não pode ser excluído pois possui lançamentos vinculados!');

                LogService::warning(
                    'DESTROY_BLOCKED_HAS_USERS',
                    'Tentou excluir uma plano contas com lançamentos vinculados.',
                    $plano,
                    [
                        'users_count' => $plano->lancamentos()->count(),
                        'registro'    => $plano->toArray(),
                    ]
                );

                Log::warning(auth()->user()->name . ' - Tentou Excluir um Plano Contas com lançamentos vinculados', ['Method' => __METHOD__, 'Data' => $id]);

                return redirect()->back();
            }

            // Guarda o snapshot do registro antes da exclusão física
            $registroExcluido = $plano->toArray();

            $plano->delete();

            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addSuccess('Excluído com Sucesso!');

            // Log de Sucesso no Banco de Dados
            LogService::info(
                'DESTROY',
                'Registro Excluído.',
                $plano,
                [
                    'registro' => $registroExcluido,
                ]
            );

            // Log em arquivo
            Log::info(auth()->user()->name . ' - Excluiu um Plano Conta', ['Method' => __METHOD__, 'Data' => $id]);

            // Retorno mantendo o filtro persistido na sessão
            $sessionKey = 'filters_cargos';
            if (session()->has($sessionKey)) {
                return redirect()->route('painel.plano-contas.index', session($sessionKey));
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
                'Erro ao excluir plano conta.',
                null,
                [
                    'plano_conta_id'      => $id,
                    'erro_mensagem'       => $e->getMessage(),
                ]
            );

            // Log em arquivo
            Log::error(auth()->user()->name . ' - Erro ao Excluir Plano Conta: ' . $e->getMessage(), [
                'Method'        => __METHOD__, 
                'PlanoContaId'  => $id,
                'Exception'     => $e
            ]);

            return redirect()->back();
        }
    }
}
