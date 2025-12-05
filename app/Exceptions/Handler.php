<?php

namespace App\Exceptions;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Tangani Exception global
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        // Tangani semua Exception untuk API
        $this->renderable(function (Throwable $e, $request) {
            if ($request->expectsJson() || $request->is('api/*')) {

                // Validation error 422
                if ($e instanceof ValidationException) {
                    return response()->json([
                        'message' => 'Validation failed',
                        'errors' => $e->errors()
                    ], 422);
                }

                // Model not found 404
                if ($e instanceof ModelNotFoundException) {
                    return response()->json([
                        'message' => 'Resource not found'
                    ], 404);
                }

                // Route not found 404
                if ($e instanceof NotFoundHttpException) {
                    return response()->json([
                        'message' => 'Endpoint not found'
                    ], 404);
                }

                // Authentication 401
                if ($e instanceof AuthenticationException) {
                    return response()->json([
                        'message' => 'Unauthenticated'
                    ], 401);
                }

                // Semua error lain = 500
                return response()->json([
                    'message' => 'Server error',
                    'error' => $e->getMessage()
                ], 500);
            }
        });
    }

    /**
     * Tangani unauthenticated untuk API
     */
    protected function unauthenticated($request, AuthenticationException $exception)
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        return redirect()->guest(route('login'));
    }
}
