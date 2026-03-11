<!doctype html>
<html lang="pt-BR">
  <head>
    <meta charset="utf-8">
    <title>Comprovante de transação</title>
  </head>
  <body style="font-family: Arial, sans-serif; color: #1f2d2e;">
    <h2>Comprovante de transação</h2>

    <p>Olá, {{ $recipientName }}.</p>
    <p>Segue o comprovante da sua movimentação:</p>

    <ul>
      <li><strong>Tipo:</strong> {{ $typeLabel }}</li>
      <li><strong>Status:</strong> {{ $statusLabel }}</li>
      <li><strong>Valor:</strong> R$ {{ $amount }}</li>
      <li><strong>Data:</strong> {{ $createdAt }}</li>
      @if ($fromEmail)
        <li><strong>Origem:</strong> {{ $fromEmail }}</li>
      @endif
      @if ($toEmail)
        <li><strong>Destino:</strong> {{ $toEmail }}</li>
      @endif
      @if ($description)
        <li><strong>Descrição:</strong> {{ $description }}</li>
      @endif
      @if ($reversalOfId)
        <li><strong>Reversão da transação:</strong> #{{ $reversalOfId }}</li>
      @endif
    </ul>

    <p>Obrigado por usar o Fluxo Verde.</p>
  </body>
</html>
