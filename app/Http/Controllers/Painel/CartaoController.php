<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Painel\CartaoRequest;
use App\Models\Bandeira;
use App\Models\Cartao;
use App\Models\Conta;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class CartaoController extends Controller
{
    public function index(Request $request)
    {
        if (!Gate::allows('visualizar_cartoes')) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');
            return redirect()->back();
        }

        $sessionKey = 'filters_cartoes';

        if ($request->has('clear')) {
            session()->forget($sessionKey);
            return redirect()->route('painel.cartoes.index');
        }

        if ($request->anyFilled(['descricao', 'bandeira_id', 'conta_id', 'active'])) {
            session([$sessionKey => $request->only(['descricao', 'bandeira_id', 'conta_id', 'active'])]);
        }

        if (empty($request->query()) && session()->has($sessionKey)) {
            return redirect()->route('painel.cartoes.index', session($sessionKey));
        }

        $filter = $request->except('_token');
        $cartoes = Cartao::search($filter)->get();
        $bandeiras = Bandeira::orderBy('descricao')->get();
        $contas = Conta::orderBy('descricao')->get();

        return view('painel.cartao.index', compact('cartoes', 'bandeiras', 'contas'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CartaoRequest $request)
    {
        if (!Gate::any(['cadastrar_cartoes'])) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');
            return redirect()->back();
        }

        $data = $request->except('_token');

        $store = Cartao::create($data);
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
            Log::info(auth()->user()->name . ' - Cadastrou um cartão', ['Method' => __METHOD__, 'Data' => $data]);

            return redirect()->back();
        }

        sweetalert()->toast(true, 'top-end', false)
            ->timer(2500)
            ->showCloseButton(true)
            ->addError('Erro ao Cadastrar!');
        Log::error(auth()->user()->name . ' - Erro ao Cadastrar cartão', ['Method' => __METHOD__, 'Data' => $data]);
        return redirect()->back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CartaoRequest $request, $id)
    {
        if (!Gate::allows('editar_cartoes')) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);

            LogService::warning(
                'UPDATE_UNAUTHORIZED',
                'Tentativa de atualização de cartão sem permissão.',
                null,
                ['user_id' => auth()->id(), 'cartao_id' => $id]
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
            $cartao = Cartao::findOrFail($id);

            if ($cartao->lancamentos()->count() > 0) {
                sweetalert()->toast(true, 'top-end', false)
                    ->timer(2500)
                    ->showCloseButton(true)
                    ->addWarning('Item não pode ser atualizado pois possui lançamentos vinculados!');

                LogService::warning(
                    'UPDATE_BLOCKED_HAS_LANCAMENTOS',
                    'Tentativa de atualizar um cartão com lançamentos vinculados.',
                    $cartao,
                    [
                        'lancamentos_count' => $cartao->lancamentos()->count(),
                        'payload_tentado'   => $data,
                    ]
                );

                Log::warning(auth()->user()->name . ' - Tentou Atualizar um cartão com lançamentos vinculados', ['Method' => __METHOD__, 'Data' => $data]);

                return redirect()->back();
            }

            $antes = $cartao->toArray();

            $cartao->update($data);
            $depois = $cartao->fresh()->toArray();

            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addSuccess('Atualizado!');

            LogService::info(
                'UPDATE',
                'Registro atualizado.',
                $cartao,
                [
                    'antes'  => $antes,
                    'depois' => $depois,
                ]
            );

            Log::info(auth()->user()->name . ' - Atualizou um cartão', ['Method' => __METHOD__, 'Data' => $data]);

            $sessionKey = 'filters_cartoes';
            if (session()->has($sessionKey)) {
                return redirect()->route('painel.cartoes.index', session($sessionKey));
            }

            return redirect()->back();

        } catch (\Throwable $e) {
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addError('Erro ao Atualizar!');

            LogService::error(
                'UPDATE_ERROR',
                'Erro ao tentar atualizar o cartão.',
                null,
                [
                    'cartao_id'       => $id,
                    'payload_enviado' => $data,
                    'erro_mensagem'   => $e->getMessage(),
                ]
            );

            Log::error(auth()->user()->name . ' - Erro ao Atualizar um Cartão: ' . $e->getMessage(), [
                'Method'    => __METHOD__,
                'CartaoID'  => $id,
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
        if (!Gate::allows('excluir_cartoes')) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);

            LogService::warning(
                'DESTROY_UNAUTHORIZED',
                'Tentativa de exclusão de cartão sem permissão.',
                null,
                ['user_id' => auth()->id(), 'cartao_id' => $id]
            );

            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');

            return redirect()->back();
        }

        try {
            $cartao = Cartao::findOrFail($id);

            if ($cartao->lancamentos()->count() > 0) {
                sweetalert()->toast(true, 'top-end', false)
                    ->timer(2500)
                    ->showCloseButton(true)
                    ->addWarning('Item não pode ser excluído pois possui lançamentos vinculados!');

                LogService::warning(
                    'DESTROY_BLOCKED_HAS_LANCAMENTOS',
                    'Tentou excluir um cartão com lançamentos vinculados.',
                    $cartao,
                    [
                        'lancamentos_count' => $cartao->lancamentos()->count(),
                        'registro'          => $cartao->toArray(),
                    ]
                );

                Log::warning(auth()->user()->name . ' - Tentou Excluir um Cartão com lançamentos vinculados', ['Method' => __METHOD__, 'Data' => $id]);

                return redirect()->back();
            }

            $registroExcluido = $cartao->toArray();

            $cartao->delete();

            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addSuccess('Excluído com Sucesso!');

            LogService::info(
                'DESTROY',
                'Registro Excluído.',
                $cartao,
                [
                    'registro' => $registroExcluido,
                ]
            );

            Log::info(auth()->user()->name . ' - Excluiu um Cartão', ['Method' => __METHOD__, 'Data' => $id]);

            $sessionKey = 'filters_cartoes';
            if (session()->has($sessionKey)) {
                return redirect()->route('painel.cartoes.index', session($sessionKey));
            }

            return redirect()->back();

        } catch (\Throwable $e) {
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addError('Erro ao Excluir!');

            LogService::error(
                'DESTROY_ERROR',
                'Erro ao excluir cartão.',
                null,
                [
                    'cartao_id'     => $id,
                    'erro_mensagem' => $e->getMessage(),
                ]
            );

            Log::error(auth()->user()->name . ' - Erro ao Excluir Cartão: ' . $e->getMessage(), [
                'Method'    => __METHOD__,
                'CartaoId'  => $id,
                'Exception' => $e
            ]);

            return redirect()->back();
        }
    }
}
