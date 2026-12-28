<?php

namespace App\Http\Controllers\Painel;

use App\Http\Controllers\Controller;
use App\Http\Requests\Painel\ParticipanteRequest;
use App\Models\Cidade;
use App\Models\Estado;
use App\Models\Participante;
use App\Services\LogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class ParticipanteController extends Controller
{
    public function index(Request $request)
    {
        if (!Gate::allows('visualizar_participantes')) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');
            return redirect()->back();
        }

        $sessionKey = 'filters_participantes';

        if ($request->has('clear')) {
            session()->forget($sessionKey);
            return redirect()->route('painel.participantes.index');
        }

        if ($request->anyFilled(['nome', 'documento', 'email', 'cidade_id'])) {
            session([$sessionKey => $request->only(['nome', 'documento', 'email', 'cidade_id'])]);
        }

        if (empty($request->query()) && session()->has($sessionKey)) {
            return redirect()->route('painel.participantes.index', session($sessionKey));
        }

        $filter = $request->except('_token');
        $participantes = Participante::search($filter)->paginate(25)->withQueryString();
        $cidades = Cidade::with('estado')->orderBy('nome')->get();

        return view('painel.participante.index', compact('participantes', 'cidades', 'filter'));
    }

    public function store(ParticipanteRequest $request)
    {
        if (!Gate::allows('cadastrar_participantes')) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');
            return redirect()->back();
        }

        $data = $request->except('_token');

        try {
            $participante = Participante::create($data);

            LogService::success(
                acao: 'STORE',
                descricao: "Cadastrou o participante: {$participante->nome}" . ($participante->documento ? " ({$participante->documento})" : ''),
                model: $participante,
                payload: ['novo' => $participante->toArray()]
            );

            Log::info(auth()->user()->name . ' - Cadastrou um participante', ['Method' => __METHOD__, 'Data' => $data]);

            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addSuccess('Cadastrado com Sucesso!');

            return redirect()->route('painel.participantes.show', $participante->id);
        } catch (\Throwable $e) {
            LogService::error(
                acao: 'STORE_ERROR',
                descricao: 'Erro ao cadastrar participante.',
                model: null,
                payload: [
                    'payload_enviado' => $data,
                    'erro_mensagem'   => $e->getMessage(),
                ]
            );

            Log::error(auth()->user()->name . ' - Erro ao Cadastrar participante: ' . $e->getMessage(), [
                'Method' => __METHOD__,
                'Data'   => $data,
            ]);

            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addError('Erro ao Cadastrar!');

            return redirect()->back()->withInput();
        }
    }

    public function show(string $id)
    {
        if (!Gate::allows('visualizar_participantes')) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');
            return redirect()->back();
        }

        $participante = Participante::with(['cidade.estado'])->find($id);

        if (!$participante) {
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Participante não encontrado!');
            return redirect()->back();
        }

        return view('painel.participante.show', compact('participante'));
    }

    public function edit(string $id)
    {
        if (!Gate::allows('editar_participantes')) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');
            return redirect()->back();
        }

        $participante = Participante::with(['cidade'])->find($id);

        if (!$participante) {
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Nenhum registro encontrado!');
            return redirect()->back();
        }

        $cidades = Cidade::orderBy('nome')->get();
        $estados = Estado::orderBy('sigla')->get();

        return view('painel.participante.edit', compact('participante', 'cidades', 'estados'));
    }

    public function update(ParticipanteRequest $request, string $id)
    {
        if (!Gate::allows('editar_participantes')) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');
            return redirect()->back();
        }

        $participante = Participante::find($id);

        if (!$participante) {
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Nenhum registro encontrado!');
            return redirect()->back();
        }

        $data = $request->except('_token', '_method');

        try {
            $antes = $participante->getOriginal();
            $participante->update($data);
            $depois = $participante->getChanges();

            LogService::success(
                acao: 'UPDATE',
                descricao: "Atualizou o participante: {$participante->nome}" . ($participante->documento ? " ({$participante->documento})" : ''),
                model: $participante,
                payload: [
                    'antes'  => array_intersect_key($antes, $depois),
                    'depois' => $depois,
                ]
            );

            Log::info(auth()->user()->name . ' - Atualizou um participante', ['Method' => __METHOD__, 'Data' => $data]);

            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addSuccess('Atualizado com Sucesso!');

            return redirect()->route('painel.participantes.show', $id);
        } catch (\Throwable $e) {
            LogService::error(
                acao: 'UPDATE_ERROR',
                descricao: 'Erro ao atualizar participante.',
                model: $participante,
                payload: [
                    'payload_enviado' => $data,
                    'erro_mensagem'   => $e->getMessage(),
                ]
            );

            Log::error(auth()->user()->name . ' - Erro ao Atualizar participante: ' . $e->getMessage(), [
                'Method' => __METHOD__,
                'Data'   => $data,
            ]);

            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addError('Erro ao Atualizar!');

            return redirect()->back()->withInput();
        }
    }

    public function destroy(string $id)
    {
        if (!Gate::allows('excluir_participantes')) {
            Log::warning(auth()->user()->name . ' - Tentou Realizar uma Operação Não Autorizada', ['Method' => __METHOD__]);
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Permissão de acesso negada!');
            return redirect()->back();
        }

        $participante = Participante::find($id);

        if (!$participante) {
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Participante não encontrado!');
            return redirect()->back();
        }

        if ($participante->lancamentos()->count() > 0) {
            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addWarning('Item não pode ser excluído pois possui lançamentos vinculados!');

            LogService::warning(
                acao: 'DESTROY_BLOCKED_HAS_LANCAMENTOS',
                descricao: 'Tentativa de excluir participante com lançamentos vinculados.',
                model: $participante,
                payload: [
                    'lancamentos_count' => $participante->lancamentos()->count(),
                    'registro'          => $participante->toArray(),
                ]
            );

            return redirect()->back();
        }

        try {
            $dadosLog = $participante->toArray();
            $participante->delete();

            LogService::info(
                acao: 'DESTROY',
                descricao: "Participante excluído: {$dadosLog['nome']}" . (!empty($dadosLog['documento']) ? " ({$dadosLog['documento']})" : ''),
                model: $participante,
                payload: ['registro' => $dadosLog]
            );

            Log::info(auth()->user()->name . ' - Excluiu um Participante', ['Method' => __METHOD__, 'Data' => $id]);

            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addSuccess('Excluído com Sucesso!');

            $sessionKey = 'filters_participantes';
            if (session()->has($sessionKey)) {
                return redirect()->route('painel.participantes.index', session($sessionKey));
            }

            return redirect()->route('painel.participantes.index');
        } catch (\Throwable $e) {
            LogService::error(
                acao: 'DESTROY_ERROR',
                descricao: 'Erro ao excluir participante.',
                model: $participante,
                payload: [
                    'participante_id' => $id,
                    'erro_mensagem'   => $e->getMessage(),
                ]
            );

            Log::error(auth()->user()->name . ' - Falha ao excluir participante.', [
                'Method' => __METHOD__,
                'Error'  => $e->getMessage(),
            ]);

            sweetalert()->toast(true, 'top-end', false)
                ->timer(2500)
                ->showCloseButton(true)
                ->addError('Não foi possível excluir! Este registro está vinculado a outras movimentações no sistema.');

            return redirect()->back();
        }
    }

    public function buscarSelect(Request $request)
    {
        $search = $request->get('q');
        $searchApenasNumeros = preg_replace('/[^0-9]/', '', (string) $search);

        $participantes = Participante::query()
            ->when($search, function ($query, $search) use ($searchApenasNumeros) {
                $query->where(function ($q) use ($search, $searchApenasNumeros) {
                    $q->where('nome', 'like', "%{$search}%");
                    if (!empty($searchApenasNumeros)) {
                        $q->orWhere('documento', 'like', "%{$searchApenasNumeros}%");
                    }
                });
            })
            ->orderBy('nome')
            ->limit(20)
            ->get(['id', 'nome', 'documento'])
            ->map(function ($participante) {
                return [
                    'id'        => $participante->id,
                    'nome'      => $participante->nome,
                    'documento' => $participante->documento,
                    'display'   => $participante->nome . ($participante->documento ? ' - ' . $participante->documento : ''),
                ];
            });

        return response()->json($participantes);
    }
}
