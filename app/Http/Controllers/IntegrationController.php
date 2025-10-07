<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\IntegrationRequest;
use App\Models\Integration;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;
use Random\RandomException;

class IntegrationController implements HasMiddleware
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
        $integrations = auth()->user()->integrations;

        return Inertia::render('integrations/Index', compact('integrations'));
    }

    /**
     * @return Response
     */
    public function create(): Response
    {
        return Inertia::render('integrations/Create');
    }

    /**
     * @throws RandomException
     */
    public function store(IntegrationRequest $request)
    {
        $integration = Integration::create([
            ...$request->validated(),
            'token' => Integration::generateToken(),
        ]);

        // TODO: translate
        return to_route('integrations.show', $integration)->with('success', 'Token created successfully.');
    }

    /**
     * @param  Integration  $integration
     *
     * @return Response
     */
    public function show(Integration $integration): Response
    {
        if (! $integration->public && $integration->user_id !== auth()->id()) {
            abort(403);
        }

        return Inertia::render('integrations/Show', compact('integration'));
    }

    public function edit(Integration $integration): Response
    {
        return Inertia::render('integrations/Edit', compact('integration'));
    }

    public function update(Integration $integration, IntegrationRequest $request): RedirectResponse
    {
        $integration->update($request->validated());

        // TODO: translate
        return to_route('integrations.show', $integration)->with('success', 'Token updated successfully.');
    }

    public function destroy(Integration $integration): RedirectResponse
    {
        if ($integration->user_id !== auth()->id()) {
            abort(403);
        }

        $integration->delete();

        // TODO: translate
        return to_route('integrations.index')->with('success', 'Token deleted successfully.');
    }
}
