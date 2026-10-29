<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
        .content { background: #f9fafb; padding: 30px; border-radius: 0 0 10px 10px; }
        .info-box { background: white; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #667eea; }
        .info-item { margin: 10px 0; padding: 8px 0; border-bottom: 1px solid #e5e7eb; }
        .info-item:last-child { border-bottom: none; }
        .label { font-weight: bold; color: #667eea; display: inline-block; width: 150px; }
        .button { display: inline-block; padding: 12px 30px; background: #667eea; color: white; text-decoration: none; border-radius: 6px; margin-top: 20px; }
        .footer { text-align: center; padding: 20px; color: #6b7280; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 style="margin: 0; font-size: 28px;">🏪 ZLMS</h1>
            <p style="margin: 10px 0 0 0; opacity: 0.9;">Nouvelle demande d'association client</p>
        </div>
        
        <div class="content">
            <p>Bonjour,</p>
            
            <p>Un nouvel utilisateur a créé un compte et demande à être associé à un compte client marchand pour accéder à la plateforme ZLMS.</p>
            
            <div class="info-box">
                <h3 style="margin-top: 0; color: #667eea;">📋 Informations de l'utilisateur</h3>
                
                <div class="info-item">
                    <span class="label">👤 Nom complet :</span>
                    <span>{{ $userName }}</span>
                </div>
                
                <div class="info-item">
                    <span class="label">📧 Email :</span>
                    <span>{{ $userEmail }}</span>
                </div>
                
                <div class="info-item">
                    <span class="label">📱 Téléphone :</span>
                    <span>{{ $userPhone }}</span>
                </div>
                
                <div class="info-item">
                    <span class="label">📍 Quartier :</span>
                    <span>{{ $neighborhood }}</span>
                </div>
                
                <div class="info-item">
                    <span class="label">🔑 ID Utilisateur :</span>
                    <span>#{{ $userId }}</span>
                </div>
            </div>
            
            <div style="background: #fef3c7; border: 1px solid #fbbf24; padding: 15px; border-radius: 8px; margin: 20px 0;">
                <strong style="color: #92400e;">⚠️ Action requise :</strong>
                <p style="margin: 10px 0 0 0; color: #78350f;">
                    Veuillez vous connecter à la plateforme ZLMS pour associer cet utilisateur à un compte client existant ou créer un nouveau compte client.
                </p>
            </div>
            
            <div style="text-align: center;">
                <a href="{{ config('app.url') }}/users" class="button">
                    Gérer les utilisateurs
                </a>
            </div>
            
            <p style="margin-top: 30px; color: #6b7280; font-size: 14px;">
                <strong>Rappel :</strong> Un utilisateur avec le rôle "client" doit être associé à un compte client marchand pour accéder aux fonctionnalités de la plateforme (commandes, import, livraisons, etc.).
            </p>
        </div>
        
        <div class="footer">
            <p>Cet email a été envoyé automatiquement par ZLMS - Zelabs Logistics Management System</p>
            <p>{{ config('app.url') }}</p>
        </div>
    </div>
</body>
</html>
