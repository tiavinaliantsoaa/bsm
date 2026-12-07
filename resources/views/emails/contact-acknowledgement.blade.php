<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ ($data['motif'] ?? '') === 'candidature' ? 'Candidature reçue' : 'Demande reçue' }} – BSM-Services</title>
</head>
<body style="font-family: Arial, sans-serif; color:#1E232C; background:#F5F0E7; padding:24px;">
    <div style="max-width:600px; margin:auto; background:#fff; border-radius:12px; padding:28px;">
        <p style="margin:0 0 4px 0; color:#6A7280; font-size:12px; letter-spacing:.08em; text-transform:uppercase;">BSM-Services</p>
        <h1 style="margin:0 0 16px 0; font-size:20px;">
            {{ ($data['motif'] ?? '') === 'candidature' ? 'Votre candidature a bien été reçue.' : 'Votre demande a bien été reçue.' }}
        </h1>
        <p>Bonjour {{ $data['firstname'] }} {{ $data['name'] }},</p>
        <p>
            @if (($data['motif'] ?? '') === 'candidature')
                Merci pour votre candidature{{ !empty($data['poste']) ? ' au poste de '.$data['poste'] : '' }}. Notre équipe l’étudie et revient vers vous rapidement.
            @else
                Merci de nous avoir contactés. Nous avons bien reçu votre message et revenons vers vous sous 24h ouvrées.
            @endif
        </p>

        <h2 style="font-size:16px; margin-top:24px;">Récapitulatif</h2>
        <p style="white-space:pre-wrap; line-height:1.6; color:#3A4150;">{{ $data['content'] }}</p>

        <hr style="border:none; border-top:1px solid #E4E7EC; margin:24px 0;">
        <p style="color:#6A7280; font-size:13px; margin:0;">
            BSM-Services — {{ $company['address']['street'] }}, {{ $company['address']['zip'] }} {{ $company['address']['city'] }}<br>
            @php $inbox = ($data['motif'] ?? '') === 'candidature' ? config('mail.recruitment.address') : $company['email']; @endphp
            <a href="mailto:{{ $inbox }}" style="color:#0E1E36;">{{ $inbox }}</a>
            · {{ $company['phone_fr'] }}
        </p>
    </div>
</body>
</html>
