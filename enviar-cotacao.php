<?php
/**
 * Proasa Saúde - Manipulador de Formulário de Email
 * Este arquivo processa o envio de formulários de cotação via e-mail
 * 
 * Hospedagem: HostGator
 * Remetente: noreply@primeplanos.com.br (Padrão do servidor)
 * Destinatário: contato@primeplanos.com.br
 */

// Configurações de CORS e Headers
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Responde a requisições OPTIONS (preflight CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Verifica se é uma requisição POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Método não permitido']);
    exit();
}

// Função para sanitizar entrada de dados
function sanitize($data)
{
    if (is_array($data))
        return $data;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

// Função para validar e-mail
function isValidEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Configurações de e-mail
$to = 'contato@primeplanos.com.br';
$from = 'noreply@primeplanos.com.br';
$fromName = 'Proasa Saúde - Site';

// Recebe os dados do formulário (suporta JSON e FormData)
$inputJSON = file_get_contents('php://input');
$input = json_decode($inputJSON, TRUE);

if ($input) {
    // Se veio via JSON (fetch body json)
    $data = $input;
} else {
    // Se veio via FormData padrão
    $data = $_POST;
}

// Extração e sanitização
$nome = isset($data['nome']) ? sanitize($data['nome']) : '';
$email = isset($data['email']) ? sanitize($data['email']) : '';
$telefone = isset($data['telefone']) ? sanitize($data['telefone']) : '';
$cidade = isset($data['cidade']) ? sanitize($data['cidade']) : '';
$estado = isset($data['estado']) ? sanitize($data['estado']) : '';
$idade = isset($data['idade']) ? sanitize($data['idade']) : '';
$observacao = isset($data['observacao']) ? sanitize($data['observacao']) : 'Nenhuma observação';

// Validação dos campos obrigatórios
$errors = [];

if (empty($nome))
    $errors[] = 'Nome é obrigatório';
if (empty($email))
    $errors[] = 'E-mail é obrigatório';
elseif (!isValidEmail($email))
    $errors[] = 'E-mail inválido';
if (empty($telefone))
    $errors[] = 'Telefone é obrigatório';
if (empty($cidade))
    $errors[] = 'Cidade é obrigatória';
if (empty($estado))
    $errors[] = 'Estado é obrigatório';
if (empty($idade))
    $errors[] = 'Idade é obrigatória';

// Se houver erros, retorna
if (!empty($errors)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => 'Erro de validação',
        'errors' => $errors
    ]);
    exit();
}

// Data e hora atual
$dataHora = date('d/m/Y H:i:s');

// Assunto do e-mail
$subject = "Nova Cotação Proasa Saúde - {$nome}";

// Corpo do e-mail em HTML
$htmlBody = "
<!DOCTYPE html>
<html lang='pt-BR'>
<head>
    <meta charset='UTF-8'>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; color: #333; background-color: #f4f6f9; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 20px auto; background: #ffffff; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); overflow: hidden; }
        .header { background: linear-gradient(135deg, #1e58a4 0%, #6dd3fb 100%); color: #fff; padding: 30px 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; font-weight: 700; letter-spacing: 0.5px; }
        .header p { margin: 5px 0 0; opacity: 0.9; font-size: 14px; }
        .content { padding: 30px; }
        .alert { background: #e8f4fd; border-left: 4px solid #1e58a4; padding: 15px; margin-bottom: 25px; border-radius: 4px; font-size: 14px; color: #0c3e7e; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .field { margin-bottom: 20px; }
        .label { display: block; font-size: 12px; text-transform: uppercase; color: #64748b; font-weight: 600; margin-bottom: 4px; }
        .value { font-size: 16px; color: #1e293b; font-weight: 500; }
        .full-width { grid-column: 1 / -1; }
        .footer { background: #f8fafc; text-align: center; padding: 20px; color: #94a3b8; font-size: 12px; border-top: 1px solid #e2e8f0; }
        .btn-action { display: inline-block; padding: 8px 16px; background: #25d366; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; font-size: 14px; margin-top: 5px; }
    </style>
</head>
<body>
    <div class='container'>
        <div class='header'>
            <h1>Nova Cotação Recebida</h1>
            <p>Proasa Saúde - Site Oficial</p>
        </div>
        <div class='content'>
            <div class='alert'>
                <strong>🔔 Origem:</strong> Esta solicitação veio através do formulário de cotação do site <strong>Proasa Saúde</strong>.
            </div>

            <div class='grid'>
                <div class='field full-width'>
                    <span class='label'>Nome do Cliente</span>
                    <div class='value'>{$nome}</div>
                </div>
                
                <div class='field'>
                    <span class='label'>Telefone</span>
                    <div class='value'>
                        {$telefone} <br>
                        <a href='https://wa.me/55" . preg_replace('/[^0-9]/', '', $telefone) . "' class='btn-action'>Chamar no WhatsApp</a>
                    </div>
                </div>

                <div class='field'>
                    <span class='label'>Idade</span>
                    <div class='value'>{$idade} anos</div>
                </div>

                <div class='field full-width'>
                    <span class='label'>E-mail</span>
                    <div class='value'><a href='mailto:{$email}'>{$email}</a></div>
                </div>

                <div class='field'>
                    <span class='label'>Cidade</span>
                    <div class='value'>{$cidade}</div>
                </div>

                <div class='field'>
                    <span class='label'>Estado</span>
                    <div class='value'>{$estado}</div>
                </div>

                <div class='field full-width'>
                    <span class='label'>Observações</span>
                    <div class='value' style='background: #f1f5f9; padding: 15px; border-radius: 8px; font-size: 14px;'>" . nl2br($observacao) . "</div>
                </div>

                <div class='field full-width'>
                    <span class='label'>Data da Solicitação</span>
                    <div class='value'>{$dataHora}</div>
                </div>
            </div>
        </div>
        <div class='footer'>
            <p>Este é um e-mail automático. Por favor, não responda diretamente para este remetente.</p>
            <p>&copy; " . date('Y') . " Proasa Saúde.</p>
        </div>
    </div>
</body>
</html>
";

// Headers do e-mail formatado
$boundary = md5(time());
$headers = "From: {$fromName} <{$from}>\r\n";
$headers .= "Reply-To: {$email}\r\n";
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/html; charset=UTF-8\r\n";
$headers .= "X-Priority: 1\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// Tenta enviar o e-mail
try {
    // Envio simples em HTML
    $mailSent = mail($to, $subject, $htmlBody, $headers);

    if ($mailSent) {
        // Sucesso
        http_response_code(200);
        echo json_encode([
            'success' => true,
            'message' => 'Sua solicitação foi enviada com sucesso! Um especialista entrará em contato em breve.'
        ]);
    } else {
        // Falha no envio
        throw new Exception("Falha na função mail()");
    }
} catch (Exception $e) {
    // Erro de exceção
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Erro ao enviar o e-mail. Por favor, tente novamente ou entre em contato pelo WhatsApp.',
        'debug' => $e->getMessage()
    ]);
}
?>