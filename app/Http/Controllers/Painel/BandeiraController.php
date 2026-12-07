<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Painel\BandeiraRequest;
use App\Models\Bandeira;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class BandeiraController extends Controller
{
    public function index(Request $request)
    {
        // 1. Abordagem defensiva (Early Return): Se não tem permissão, barra logo de cara.
        if (!Gate::allows('visualizar_bandeiras')) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');
            return redirect()->back();
        }

        // Define uma chave única na session para os filtros DESTA tela
        $sessionKey = 'filters_bandeiras';

        // Cenário Especial: Usuário clicou explicitamente em "Limpar Filtros" (?clear=1 na URL)
        if ($request->has('clear')) {
            session()->forget($sessionKey);
            // Redireciona para a rota limpa sem o '?clear=1' ficar poluindo a URL
            return redirect()->route('painel.bandeiras.index');
        }

        // Cenário de Submissão: Usuário enviou o formulário com novos filtros
        if ($request->anyFilled(['descricao', 'active'])) {
            // Salva os filtros atuais na Session
            session([$sessionKey => $request->only(['descricao', 'active'])]);
        }

        // Cenário de Navegação/Voltar: Entrou na tela sem filtros na URL, mas TEM histórico salvo
        if (empty($request->query()) && session()->has($sessionKey)) {
            // Restaura o estado redirecionando com os filtros salvos!
            return redirect()->route('painel.bandeiras.index', session($sessionKey));
        }

        $filter = $request->except('_token');
        $bandeiras = Bandeira::search($filter)->get();

        return view('painel.bandeira.index', compact('bandeiras'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BandeiraRequest $request)
    {
        if (!Gate::any(['cadastrar_bandeiras'])) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');
            return redirect()->back();
        }

        $data = $request->except('_token');

        $store = Bandeira::create($data);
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
            Log::info(auth()->user()->name . ' - Cadastrou uma bandeira', ['Method' => __METHOD__, 'Data' => $data]);

            return redirect()->back();
        }

        sweetalert()->toast(true, 'top-end', false)
            ->timer(2500)
            ->showCloseButton(true)
            ->addError('Erro ao Cadastrar!');
        Log::error(auth()->user()->name . ' - Erro ao Cadastrar bandeira', ['Method' => __METHOD__, 'Data' => $data]);
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BandeiraRequest $request, $id)
    {
        // 1. Acesso Não Autorizado
        if (!Gate::allows('editar_bandeiras')) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);

            LogService::warning(
                'UPDATE_UNAUTHORIZED',
                'Tentativa de atualização de bandeira sem permissão.',
                null,
                ['user_id' => auth()->id(), 'bandeira_id' => $id]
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
            $bandeira = Bandeira::findOrFail($id);

            // 2. Validação de Regra de Negócio: Bloqueia se houver cartões vinculados
            if ($bandeira->cartoes()->count() > 0) {
                sweetalert()->toast(true, 'top-end', false)
                    ->timer(2500)
                    ->showCloseButton(true)
                    ->addWarning('Item não pode ser atualizado pois possui cartões vinculados!');

                LogService::warning(
                    'UPDATE_BLOCKED_HAS_CARTOES',
                    'Tentativa de atualizar uma bandeira com cartões vinculados.',
                    $bandeira,
                    [
                        'cartoes_count'  => $bandeira->cartoes()->count(),
                        'payload_tentado' => $data,
                    ]
                );

                Log::warning(auth()->user()->name . ' - Tentou Atualizar uma bandeira com cartões vinculados', ['Method' => __METHOD__, 'Data' => $data]);

                return redirect()->back();
            }

            $antes = $bandeira->toArray();

            $bandeira->update($data);
            $depois = $bandeira->fresh()->toArray();

            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addSuccess('Atualizado!');

            // Log no Banco de Dados com snapshot de 'antes' e 'depois'
            LogService::info(
                'UPDATE',
                'Registro atualizado.',
                $bandeira,
                [
                    'antes'  => $antes,
                    'depois' => $depois,
                ]
            );

            // Log em arquivo
            Log::info(auth()->user()->name . ' - Atualizou uma bandeira', ['Method' => __METHOD__, 'Data' => $data]);

            // Retorno mantendo o filtro persistido na sessão
            $sessionKey = 'filters_bandeiras';
            if (session()->has($sessionKey)) {
                return redirect()->route('painel.bandeiras.index', session($sessionKey));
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
                'Erro ao tentar atualizar a bandeira.',
                null,
                [
                    'bandeira_id'     => $id,
                    'payload_enviado' => $data,
                    'erro_mensagem'   => $e->getMessage(),
                ]
            );

            // Log em arquivo
            Log::error(auth()->user()->name . ' - Erro ao Atualizar uma Bandeira: ' . $e->getMessage(), [
                'Method'      => __METHOD__,
                'BandeiraID'  => $id,
                'Data'        => $data,
                'Exception'   => $e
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
        if (!Gate::allows('excluir_bandeiras')) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);

            LogService::warning(
                'DESTROY_UNAUTHORIZED',
                'Tentativa de exclusão de bandeira sem permissão.',
                null,
                ['user_id' => auth()->id(), 'bandeira_id' => $id]
            );

            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');

            return redirect()->back();
        }

        try {
            $bandeira = Bandeira::findOrFail($id);

            // 2. Validação de Regra de Negócio: Bloqueia se houver cartões vinculados
            if ($bandeira->cartoes()->count() > 0) {
                sweetalert()->toast(true, 'top-end', false)
                    ->timer(2500)
                    ->showCloseButton(true)
                    ->addWarning('Item não pode ser excluído pois possui cartões vinculados!');

                LogService::warning(
                    'DESTROY_BLOCKED_HAS_CARTOES',
                    'Tentou excluir uma bandeira com cartões vinculados.',
                    $bandeira,
                    [
                        'cartoes_count' => $bandeira->cartoes()->count(),
                        'registro'      => $bandeira->toArray(),
                    ]
                );

                Log::warning(auth()->user()->name . ' - Tentou Excluir uma Bandeira com cartões vinculados', ['Method' => __METHOD__, 'Data' => $id]);

                return redirect()->back();
            }

            // Guarda o snapshot do registro antes da exclusão física
            $registroExcluido = $bandeira->toArray();

            $bandeira->delete();

            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addSuccess('Excluído com Sucesso!');

            // Log de Sucesso no Banco de Dados
            LogService::info(
                'DESTROY',
                'Registro Excluído.',
                $bandeira,
                [
                    'registro' => $registroExcluido,
                ]
            );

            // Log em arquivo
            Log::info(auth()->user()->name . ' - Excluiu uma Bandeira', ['Method' => __METHOD__, 'Data' => $id]);

            // Retorno mantendo o filtro persistido na sessão
            $sessionKey = 'filters_bandeiras';
            if (session()->has($sessionKey)) {
                return redirect()->route('painel.bandeiras.index', session($sessionKey));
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
                'Erro ao excluir bandeira.',
                null,
                [
                    'bandeira_id'   => $id,
                    'erro_mensagem' => $e->getMessage(),
                ]
            );

            // Log em arquivo
            Log::error(auth()->user()->name . ' - Erro ao Excluir Bandeira: ' . $e->getMessage(), [
                'Method'     => __METHOD__,
                'BandeiraId' => $id,
                'Exception'  => $e
            ]);

            return redirect()->back();
        }
    }
}
