<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\CSTokenRequest;
use App\Models\CSToken;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;

class CSTokenController implements HasMiddleware
{
    /**
     * Get the middleware that should be assigned to the controller.
     *
     * @return array<int,Middleware|Closure|string>
     */
    public static function middleware(): array
    {
        return [
            'auth',
            'verified',
        ];
    }

    public function index(): Response
    {
        $cs_tokens = auth()->user()->tokens;

        return Inertia::render('cs_tokens/Index', compact('cs_tokens'));
    }

    /**
     * @return Response
     */
    public function create(): Response
    {
        return Inertia::render('cs_tokens/Create');
    }

    public function store(CSTokenRequest $request)
    {
        $cs_token = CSToken::create([
            ...$request->validated(),
            'token' => CSToken::generate(),
        ]);

        // TODO: translate
        return to_route('cs_tokens.show', $cs_token)->with('success', 'Token created successfully.');
    }

    /**
     * @param  CSToken  $cs_token
     *
     * @return Response
     */
    public function show(CSToken $cs_token): Response
    {
        if (! $cs_token->public && $cs_token->user_id !== auth()->id()) {
            abort(403);
        }

        return Inertia::render('cs_tokens/Show', compact('cs_token'));
    }

    public function edit(CSToken $cs_token): Response
    {
        return Inertia::render('cs_tokens/Edit', compact('cs_token'));
    }

    public function update(CSToken $cs_token, CSTokenRequest $request): RedirectResponse
    {
        $cs_token->update($request->validated());

        // TODO: translate
        return to_route('cs_tokens.show', $cs_token)->with('success', 'Token updated successfully.');
    }

    public function destroy(CSToken $cs_token): RedirectResponse
    {
        if ($cs_token->user_id !== auth()->id()) {
            abort(403);
        }

        $cs_token->delete();

        // TODO: translate
        return to_route('cs_tokens.index')->with('success', 'Token deleted successfully.');
    }
}
