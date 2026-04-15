<?php

namespace App\Helpers;

use Illuminate\Http\Response as HttpResponse;

class Response
{
    protected $statusCode;
    protected $message;
    protected $data;
    protected $errors;

    // Constants for status codes and messages
  const HTTP_OK                    = HttpResponse::HTTP_OK;
  const HTTP_BAD_REQUEST           = HttpResponse::HTTP_BAD_REQUEST;
  const HTTP_UNAUTHORIZED          = HttpResponse::HTTP_UNAUTHORIZED;
  const HTTP_LOCKED                = HttpResponse::HTTP_LOCKED;
  const HTTP_NOT_ACCEPTABLE        = HttpResponse::HTTP_NOT_ACCEPTABLE;
  const HTTP_INTERNAL_SERVER_ERROR = HttpResponse::HTTP_INTERNAL_SERVER_ERROR;
  const HTTP_DATA_REQUIRED         = HttpResponse::HTTP_EXPECTATION_FAILED;

    const STATUS_SUCCESS = 'success';
    const STATUS_FAILURE = 'failure';
    

    public function __construct()
    {
        $this->statusCode = self::HTTP_OK; // Default status code
        $this->message = 'Success'; // Default message
        $this->data = null; // Default data
        $this->errors = null; // Default errors
    }

    public function setStatusCode($code, $status = self::STATUS_SUCCESS)
    {
        $this->statusCode = $code;
        $this->message = $status === self::STATUS_FAILURE ? 'Error occurred' : 'Success'; // Set message based on status
        return $this; // Allow method chaining
    }

    public function setMessage($message)
    {
        $this->message = $message;
        return $this; // Allow method chaining
    }

    public function setApiData($data)
    {
        $this->data = $data;
        return $this; // Allow method chaining
    }

    public function setErrors($errors)
    {
        $this->errors = $errors;
        return $this; // Allow method chaining
    }

    public function sendApiResponse()
    {
        return response()->json([
            'status' => $this->statusCode === self::HTTP_OK ? 'success' : 'error',
            'message' => $this->message,
            'data' => $this->data,
            'errors' => $this->errors,
        ], $this->statusCode);
    }
}
