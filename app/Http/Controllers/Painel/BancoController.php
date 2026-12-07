<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Painel\BancoRequest;
use App\Models\Banco;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class BancoController extends Controller
{
    public function index(Request $request)
    {
        // 1. Abordagem defensiva (Early Return): Se não tem permissão, barra logo de cara.
        if (!Gate::allows('visualizar_bancos')) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');
            return redirect()->back();
        }

        // Define uma chave única na session para os filtros DESTA tela
        $sessionKey = 'filters_bancos';

        // Cenário Especial: Usuário clicou explicitamente em "Limpar Filtros" (?clear=1 na URL)
        if ($request->has('clear')) {
            session()->forget($sessionKey);
            // Redireciona para a rota limpa sem o '?clear=1' ficar poluindo a URL
            return redirect()->route('painel.bancos.index');
        }

        // Cenário de Submissão: Usuário enviou o formulário com novos filtros
        if ($request->anyFilled(['codigo', 'descricao', 'active'])) {
            // Salva os filtros atuais na Session
            session([$sessionKey => $request->only(['codigo', 'descricao', 'active'])]);
        }

        // Cenário de Navegação/Voltar: Entrou na tela sem filtros na URL, mas TEM histórico salvo
        if (empty($request->query()) && session()->has($sessionKey)) {
            // Restaura o estado redirecionando com os filtros salvos!
            return redirect()->route('painel.bancos.index', session($sessionKey));
        }

        $filter = $request->except('_token');
        $bancos = Banco::search($filter)->get();

        return view('painel.banco.index', compact('bancos'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BancoRequest $request)
    {
        if (!Gate::any(['cadastrar_bancos'])) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');
            return redirect()->back();
        }

        $data = $request->except('_token');

        $store = Banco::create($data);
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
            Log::info(auth()->user()->name . ' - Cadastrou um banco', ['Method' => __METHOD__, 'Data' => $data]);

            return redirect()->back();
        }

        sweetalert()->toast(true, 'top-end', false)
            ->timer(2500)
            ->showCloseButton(true)
            ->addError('Erro ao Cadastrar!');
        Log::error(auth()->user()->name . ' - Erro ao Cadastrar banco', ['Method' => __METHOD__, 'Data' => $data]);
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BancoRequest $request, $id)
    {
        // 1. Acesso Não Autorizado
        if (!Gate::allows('editar_bancos')) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);

            LogService::warning(
                'UPDATE_UNAUTHORIZED',
                'Tentativa de atualização de banco sem permissão.',
                null,
                ['user_id' => auth()->id(), 'banco_id' => $id]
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
            $banco = Banco::findOrFail($id);

            // 2. Validação de Regra de Negócio: Bloqueia se houver contas vinculadas
            if ($banco->contas()->count() > 0) {
                sweetalert()->toast(true, 'top-end', false)
                    ->timer(2500)
                    ->showCloseButton(true)
                    ->addWarning('Item não pode ser atualizado pois possui contas vinculadas!');

                LogService::warning(
                    'UPDATE_BLOCKED_HAS_CONTAS',
                    'Tentativa de atualizar um banco com contas vinculadas.',
                    $banco,
                    [
                        'contas_count'   => $banco->contas()->count(),
                        'payload_tentado' => $data,
                    ]
                );

                Log::warning(auth()->user()->name . ' - Tentou Atualizar um banco com contas vinculadas', ['Method' => __METHOD__, 'Data' => $data]);

                return redirect()->back();
            }

            $antes = $banco->toArray();

            $banco->update($data);
            $depois = $banco->fresh()->toArray();

            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addSuccess('Atualizado!');

            // Log no Banco de Dados com snapshot de 'antes' e 'depois'
            LogService::info(
                'UPDATE',
                'Registro atualizado.',
                $banco,
                [
                    'antes'  => $antes,
                    'depois' => $depois,
                ]
            );

            // Log em arquivo
            Log::info(auth()->user()->name . ' - Atualizou um banco', ['Method' => __METHOD__, 'Data' => $data]);

            // Retorno mantendo o filtro persistido na sessão
            $sessionKey = 'filters_bancos';
            if (session()->has($sessionKey)) {
                return redirect()->route('painel.bancos.index', session($sessionKey));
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
                'Erro ao tentar atualizar o banco.',
                null,
                [
                    'banco_id'        => $id,
                    'payload_enviado' => $data,
                    'erro_mensagem'   => $e->getMessage(),
                ]
            );

            // Log em arquivo
            Log::error(auth()->user()->name . ' - Erro ao Atualizar um Banco: ' . $e->getMessage(), [
                'Method'    => __METHOD__,
                'BancoID'   => $id,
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
        if (!Gate::allows('excluir_bancos')) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);

            LogService::warning(
                'DESTROY_UNAUTHORIZED',
                'Tentativa de exclusão de banco sem permissão.',
                null,
                ['user_id' => auth()->id(), 'banco_id' => $id]
            );

            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');

            return redirect()->back();
        }

        try {
            $banco = Banco::findOrFail($id);

            // 2. Validação de Regra de Negócio: Bloqueia se houver contas vinculadas
            if ($banco->contas()->count() > 0) {
                sweetalert()->toast(true, 'top-end', false)
                    ->timer(2500)
                    ->showCloseButton(true)
                    ->addWarning('Item não pode ser excluído pois possui contas vinculadas!');

                LogService::warning(
                    'DESTROY_BLOCKED_HAS_CONTAS',
                    'Tentou excluir um banco com contas vinculadas.',
                    $banco,
                    [
                        'contas_count' => $banco->contas()->count(),
                        'registro'     => $banco->toArray(),
                    ]
                );

                Log::warning(auth()->user()->name . ' - Tentou Excluir um Banco com contas vinculadas', ['Method' => __METHOD__, 'Data' => $id]);

                return redirect()->back();
            }

            // Guarda o snapshot do registro antes da exclusão física
            $registroExcluido = $banco->toArray();

            $banco->delete();

            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addSuccess('Excluído com Sucesso!');

            // Log de Sucesso no Banco de Dados
            LogService::info(
                'DESTROY',
                'Registro Excluído.',
                $banco,
                [
                    'registro' => $registroExcluido,
                ]
            );

            // Log em arquivo
            Log::info(auth()->user()->name . ' - Excluiu um Banco', ['Method' => __METHOD__, 'Data' => $id]);

            // Retorno mantendo o filtro persistido na sessão
            $sessionKey = 'filters_bancos';
            if (session()->has($sessionKey)) {
                return redirect()->route('painel.bancos.index', session($sessionKey));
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
                'Erro ao excluir banco.',
                null,
                [
                    'banco_id'      => $id,
                    'erro_mensagem' => $e->getMessage(),
                ]
            );

            // Log em arquivo
            Log::error(auth()->user()->name . ' - Erro ao Excluir Banco: ' . $e->getMessage(), [
                'Method'   => __METHOD__,
                'BancoId'  => $id,
                'Exception' => $e
            ]);

            return redirect()->back();
        }
    }
}
