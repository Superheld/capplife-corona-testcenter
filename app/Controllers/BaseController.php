<?php

namespace App\Controllers;

use App\Models\CenterModel;
use App\Models\PartnerModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var array
     */
    protected $helpers = ['form', 'auth', 'url', 'cookie', 'nm_allgemeiner'];

    // -------------------------------------------------------------

    protected $data = [];

    protected $partners; // TODO Refactor to Dashboard
    protected $centers;  // TODO Refactor to Dashboard

    protected $authorization;
    protected $authentication;

    protected $session;
    protected $validation;
    protected $time;
    protected $security;

    /**
     * Constructor.
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        $this->partners = new PartnerModel();
        $this->centers  = new CenterModel();

        // E.g.: $this->session = \Config\Services::session();
        $this->session        = service('session');
        $this->security       = service('security');

        // Messages
        if (session()->has('messages'))
            $this->data['messages'] = $this->session->get('messages');

    }
}
