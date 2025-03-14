<?php

namespace ExceptionHandle;

use Psr\Http\Message\ServerRequestInterface;
use Slim\Exception\HttpSpecializedException;
use Throwable;

class TypeErrorParameters extends HttpSpecializedException {

    protected $code = 400;
    protected string $title = "Method query params or body is not specified";
    protected $message =  "Bad Parameters or Body, The API need parameters for this method or need a body.";

    public function __construct(ServerRequestInterface $request,?Throwable $previous = null)
    {
        parent::__construct($request, $this->message, $previous);
    }

}
