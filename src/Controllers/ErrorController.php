<?php
declare(strict_types=1);
namespace App\Controllers;
final class ErrorController extends BaseController {public function notFound(): void {$this->render('404',['title'=>'Страница не найдена']);}}
