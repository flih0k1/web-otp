<?php
namespace App\Controllers;

class Testemail extends BaseController
{
    public function index()
    {
        $email = service('email');
$email->setFrom(
    env('email.SMTPUser'),
    'UAI Secure Login'
);

        $email->setTo('fitragaahl616@gmail.com');
        $email->setSubject('TEST SMTP CI4');
        $email->setMessage('<h3>SMTP BERHASIL</h3><p>Email ini dikirim dari localhost</p>');

        if ($email->send()) {
            return 'Email BERHASIL terkirim';
        } else {
            return $email->printDebugger(['headers','subject','body']);
        }
    }
}
