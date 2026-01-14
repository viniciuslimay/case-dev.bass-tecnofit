<?php

namespace App\Job;

use Hyperf\AsyncQueue\Job;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

class SendWithdrawEmailJob extends Job
{
    protected array $payload;

    public function __construct(array $payload)
    {
        $this->payload = $payload;
    }

    public function handle(): void
    {
        $mail = new PHPMailer(true);

        try {
            $mail->isSMTP();
            $mail->Host       = 'mailhog';
            $mail->Port       = 1025;
            $mail->SMTPAuth   = false;

            $mail->setFrom('viniciuslimay@gmail.com', 'Case');
            $mail->addAddress($this->payload['to']);

            $mail->isHTML(true);
            $mail->Subject = 'Comprovante de Saque PIX';
            $mail->Body    = "
                <h2>Saque Realizado!</h2>
                <p><strong>Valor:</strong> R$ {$this->payload['amount']}</p>
                <p><strong>Chave PIX:</strong> {$this->payload['pix_key']}</p>
                <p><strong>Data/Hora:</strong> {$this->payload['created_at']}</p>
            ";

            $mail->send();
            echo "E-mail enviado para {$this->payload['to']} via Mailhog\n";
        } catch (Exception $e) {
            echo "Erro ao enviar e-mail: {$mail->ErrorInfo}\n";
            throw $e;
        }
    }
}