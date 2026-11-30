<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Mahasiswa;
use Psr\Log\LoggerInterface;

/**
 * BaseController: tempat logika yang dipakai semua controller.
 *
 * Untuk keamanan, deklarasikan method baru sebagai protected atau private.
 */
abstract class BaseController extends Controller
{
    protected const APP_NAME = 'Admin CI4';

    /**
     * Helper yang otomatis dimuat (base_url(), dll.).
     *
     * @var list<string>
     */
    protected $helpers = ['url'];

    /**
     * @param CLIRequest|IncomingRequest $request
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger): void
    {
        // Jangan pindahkan baris ini.
        parent::initController($request, $response, $logger);
    }

    /**
     * Render view dengan data bersama untuk layout (nama aplikasi, user, menu aktif).
     * Semua controller halaman memanggil ini, sehingga layout tidak perlu diisi berulang (DRY).
     *
     * @param array<string, mixed> $data
     */
    protected function render(string $view, array $data = []): string
    {
        $shared = [
            'appName' => self::APP_NAME,
            'user'    => config(Mahasiswa::class),
            'segment' => $this->request->getUri()->getSegment(1),
        ];

        return view($view, array_merge($shared, $data));
    }
}
