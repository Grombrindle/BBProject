<?php

namespace App\Traits;

trait ResponseTrait
{
    /**
     * Return a success JSON response.
     *
     * @param mixed $result
     * @param string $message
     * @param int $statusCode
     * @return \Illuminate\Http\JsonResponse
     */
    protected function successResponse($result = null, string $message = '', int $statusCode = 200)
    {
        return response()->json([
            'success' => true,
            'result' => $result,
            'statusCode' => $statusCode,
            'message' => $message,
            'error' => null
        ], $statusCode);
    }

    /**
     * Return an error JSON response.
     *
     * @param string $message
     * @param int $statusCode
     * @param mixed $error
     * @param mixed $result
     * @return \Illuminate\Http\JsonResponse
     */
    protected function errorResponse(string $message, int $statusCode, $error = null, $result = null)
    {
        return response()->json([
            'success' => false,
            'result' => $result,
            'statusCode' => $statusCode,
            'message' => $message,
            'error' => $error
        ], $statusCode);
    }

    /**
     * Return a validation error JSON response.
     *
     * @param \Illuminate\Validation\ValidationException $exception
     * @return \Illuminate\Http\JsonResponse
     */
    protected function validationErrorResponse(\Illuminate\Validation\ValidationException $exception)
    {
        return $this->errorResponse(
            'Validation failed',
            422,
            $exception->errors()
        );
    }

    /**
     * Return an unauthorized error response.
     *
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function unauthorizedResponse(string $message = 'Unauthorized')
    {
        return $this->errorResponse($message, 401);
    }

    /**
     * Return a forbidden error response.
     *
     * @param string $message
     * @param string $error
     * @return \Illuminate\Http\JsonResponse
     */
    protected function forbiddenResponse(string $message = 'Forbidden', string $error = 'Invalid token scope')
    {
        return $this->errorResponse($message, 403, $error);
    }

    /**
     * Return a not found error response.
     *
     * @param string $message
     * @return \Illuminate\Http\JsonResponse
     */
    protected function notFoundResponse(string $message = 'Not Found')
    {
        return $this->errorResponse($message, 404);
    }

    /**
     * Return an internal server error response.
     *
     * @param string $message
     * @param \Exception|null $exception
     * @return \Illuminate\Http\JsonResponse
     */
    protected function serverErrorResponse(string $message = 'Internal Server Error', \Exception $exception = null)
    {
        return $this->errorResponse(
            $message,
            500,
            config('app.debug') && $exception ? $exception->getMessage() : null
        );
    }
}