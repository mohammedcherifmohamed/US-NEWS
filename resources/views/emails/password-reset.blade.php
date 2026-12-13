<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; color: #17212b; line-height: 1.5; max-width: 560px; margin: 0 auto; padding: 24px;">
  <h2 style="margin: 0 0 12px; font-size: 18px; color: #0b7a6e;">YASRA TEX</h2>
  <p>Bonjour {{ $user->name }},</p>
  <p>Vous avez demandé la réinitialisation de votre mot de passe.</p>
  <p style="margin: 24px 0;">
    <a href="{{ $url }}" style="background: #0b7a6e; color: #ffffff; text-decoration: none; padding: 10px 18px; border-radius: 6px; display: inline-block;">
      Réinitialiser mon mot de passe
    </a>
  </p>
  <p style="font-size: 13px; color: #667381;">Ce lien expire dans 60 minutes. Si vous n'êtes pas à l'origine de cette demande, ignorez cet email.</p>
</body>
</html>
