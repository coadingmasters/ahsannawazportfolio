<?php

/*
 * The free email check (/email-domain-check): who is who in the world of email. The rules are in app/Support/Mail.
 * To change something: edit this file, run the tests, push.
 */
return [

    // false = the page is hidden: no link, not in the sitemap, and visitors are sent to the email service. The owner still sees it after the login.
    // Hidden since 2026-12-30, until ahsansystems.com itself has a good DMARC line. true brings everything back.
    'live' => false,

    // The day the rules of Google, Yahoo and Microsoft were read last.
    'checked' => '2026-12-29',

    // Two public services that answer DNS questions over https. When the first fails, the second is asked.
    'dns' => ['https://dns.google/resolve', 'https://cloudflare-dns.com/dns-query'],

    // Services that send emails: a part of the SPF line => name.
    'senders' => [
        '_spf.google.com' => 'Google Workspace', 'spf.protection.outlook.com' => 'Microsoft 365', 'zoho' => 'Zoho', 'zcsend.net' => 'Zoho',
        'sendgrid.net' => 'SendGrid', 'mailgun.org' => 'Mailgun', 'amazonses.com' => 'Amazon SES', 'mcsv.net' => 'Mailchimp',
        'mandrillapp.com' => 'Mailchimp Transactional', 'sendinblue.com' => 'Brevo', 'brevo.com' => 'Brevo', 'hubspotemail.net' => 'HubSpot',
        'zendesk.com' => 'Zendesk', 'freshdesk.com' => 'Freshdesk', 'freshemail.io' => 'Freshworks', 'mtasv.net' => 'Postmark',
        'hostinger.com' => 'Hostinger Email', 'privateemail.com' => 'Namecheap Private Email', 'web-hosting.com' => 'Namecheap Hosting',
        'secureserver.net' => 'GoDaddy', 'ionos.com' => 'IONOS', 'perfora.net' => 'IONOS', 'kundenserver.de' => 'IONOS',
        'messagingengine.com' => 'Fastmail', 'protonmail.ch' => 'Proton Mail', 'salesforce.com' => 'Salesforce', 'exacttarget.com' => 'Salesforce Marketing Cloud',
        'pardot.com' => 'Salesforce Pardot', 'emsd1.com' => 'ActiveCampaign', 'constantcontact.com' => 'Constant Contact', 'elasticemail' => 'Elastic Email',
        'sparkpostmail.com' => 'SparkPost', 'mailjet.com' => 'Mailjet', 'mimecast.com' => 'Mimecast', 'pphosted.com' => 'Proofpoint',
        'ppe-hosted.com' => 'Proofpoint', '_netblocks' => 'Google Workspace', 'cloudflare.net' => 'Cloudflare Email', 'improvmx.com' => 'ImprovMX', 'titan.email' => 'Titan',
        'icloud.com' => 'iCloud Mail', 'mailchannels.net' => 'MailChannels', 'createsend.com' => 'Campaign Monitor', 'mktomail.com' => 'Marketo',
        'helpscoutemail.com' => 'Help Scout', 'migadu.com' => 'Migadu', 'mailerlite' => 'MailerLite', 'mlsend.com' => 'MailerLite', 'mailersend' => 'MailerSend',
        'bluehost.com' => 'Bluehost', 'websitewelcome.com' => 'HostGator', 'smtp2go.com' => 'SMTP2GO', 'firebasemail.com' => 'Firebase',
        'stspg-customer.com' => 'Statuspage', 'atlassian.net' => 'Atlassian', 'qualtrics.com' => 'Qualtrics', 'workday' => 'Workday', 'docusign.net' => 'DocuSign',
        'yandex' => 'Yandex', 'ovh.com' => 'OVHcloud', 'gandi.net' => 'Gandi', 'dreamhost.com' => 'DreamHost', 'siteground' => 'SiteGround', 'mailspamprotection.com' => 'SiteGround',
    ],

    // Services that receive emails: a part of the MX line => name.
    'inboxes' => [
        'google.com' => 'Google Workspace', 'googlemail.com' => 'Google Workspace', 'outlook.com' => 'Microsoft 365', 'mx.microsoft' => 'Microsoft 365',
        'zoho' => 'Zoho', 'hostinger.com' => 'Hostinger Email', 'secureserver.net' => 'GoDaddy', 'privateemail.com' => 'Namecheap Private Email',
        'web-hosting.com' => 'Namecheap Hosting', 'registrar-servers.com' => 'Namecheap forwarding', 'messagingengine.com' => 'Fastmail', 'protonmail.ch' => 'Proton Mail', 'titan.email' => 'Titan',
        'mimecast' => 'Mimecast', 'pphosted.com' => 'Proofpoint', 'ppe-hosted.com' => 'Proofpoint', 'barracudanetworks.com' => 'Barracuda', 'iphmx.com' => 'Cisco Secure Email',
        'cloudflare.net' => 'Cloudflare Email', 'improvmx.com' => 'ImprovMX', 'icloud.com' => 'iCloud Mail', 'ionos' => 'IONOS', 'kundenserver.de' => 'IONOS', 'perfora.net' => 'IONOS',
        'amazonaws.com' => 'Amazon SES', 'yandex' => 'Yandex', 'ovh.net' => 'OVHcloud', 'gandi.net' => 'Gandi', 'migadu.com' => 'Migadu', 'mailgun.org' => 'Mailgun', 'sendgrid.net' => 'SendGrid',
        'zendesk.com' => 'Zendesk', 'dreamhost.com' => 'DreamHost', 'mailspamprotection.com' => 'SiteGround', 'bluehost.com' => 'Bluehost',
    ],

    // Companies that keep the DNS lines: a part of the name server => name.
    'hosts' => [
        'cloudflare.com' => 'Cloudflare', 'domaincontrol.com' => 'GoDaddy', 'registrar-servers.com' => 'Namecheap', 'web-hosting.com' => 'Namecheap', 'awsdns' => 'Amazon Route 53',
        'googledomains.com' => 'Squarespace Domains or Google Cloud', 'squarespacedns.com' => 'Squarespace', 'dns-parking.com' => 'Hostinger', 'hostinger.com' => 'Hostinger',
        'ui-dns' => 'IONOS', 'wixdns.net' => 'Wix', 'nsone.net' => 'NS1', 'dnsimple' => 'DNSimple', 'azure-dns' => 'Microsoft Azure', 'vercel-dns.com' => 'Vercel', 'digitalocean.com' => 'DigitalOcean',
        'siteground' => 'SiteGround', 'bluehost.com' => 'Bluehost', 'hostgator.com' => 'HostGator', 'dreamhost.com' => 'DreamHost', 'hover.com' => 'Hover', 'ovh' => 'OVHcloud', 'gandi.net' => 'Gandi',
        'name.com' => 'Name.com', 'porkbun.com' => 'Porkbun', 'dynect.net' => 'Oracle Dyn', 'ultradns' => 'UltraDNS', 'akam.net' => 'Akamai', 'netlify' => 'Netlify', 'wordpress.com' => 'WordPress.com', 'shopify' => 'Shopify',
        'linode.com' => 'Akamai Linode', 'hetzner' => 'Hetzner', 'worldnic.com' => 'Network Solutions', 'register.com' => 'Register.com', 'stabletransit.com' => 'Rackspace', 'wpengine' => 'WP Engine', 'google.com' => 'Google',
    ],

    // Usual names of DKIM keys. A domain can use any name, so "not found" never means "not there".
    'selectors' => [
        'google', 'selector1', 'selector2', 'default', 'dkim', 'mail', 'email', 'smtp', 'k1', 'k2', 'k3', 's1', 's2', 's1024', 's2048', 'm1', 'm2', 'mx', 'key1', 'key2',
        'dkim1', 'dkim2', 'dk', 'mandrill', 'mte1', 'mte2', 'zoho', 'zmail', 'zohomail', 'hostingermail1', 'hostingermail2', 'hostingermail3', 'hostingermail-a', 'hostingermail-b', 'hostingermail-c',
        'pm', 'pm-bounces', 'protonmail', 'protonmail2', 'protonmail3', 'fm1', 'fm2', 'fm3', 'mesmtp', 'sig1', 'cf2024-1', 'zendesk1', 'zendesk2', 'brevo1', 'brevo2', 'ctct1', 'ctct2',
        'titan1', 'titan2', 'privateemail', 'resend', 'mailjet', 'api', 'acdkim1', 'acdkim2', 'kl', 'kl2', 'krs', 'smtpapi', 'sm', 'litesrv', 'ml', 'cm', 'everlytickey1', 'intercom', 'pic', 'mg', 'x', 'a1', '20230601', '20221208', '20210112',
    ],

    // The boxes "who sends for you": name => the part of the SPF line that this service asks for.
    'builder' => [
        'Google Workspace' => 'include:_spf.google.com',
        'Microsoft 365' => 'include:spf.protection.outlook.com',
        'Hostinger Email' => 'include:_spf.mail.hostinger.com',
        'Zoho' => 'include:zohomail.com',
        'GoDaddy' => 'include:secureserver.net',
        'Namecheap Private Email' => 'include:spf.privateemail.com',
        'Titan' => 'include:spf.titan.email',
        'Fastmail' => 'include:spf.messagingengine.com',
        'Proton Mail' => 'include:_spf.protonmail.ch',
        'SendGrid' => 'include:sendgrid.net',
        'Mailgun' => 'include:mailgun.org',
        'Brevo' => 'include:spf.brevo.com',
        'Zendesk' => 'include:mail.zendesk.com',
    ],

    // Where to switch DKIM on.
    'dkim' => [
        'Google Workspace' => ['In the Google Admin console: Apps, Google Workspace, Gmail, Authenticate email. Choose 2048 bit, copy the line to your DNS and press Start authentication.', 'https://support.google.com/a/answer/174124'],
        'Microsoft 365' => ['In the Microsoft Defender portal: Policies, Email authentication settings, DKIM. Add the two lines it shows to your DNS, then switch your domain on.', 'https://learn.microsoft.com/en-us/defender-office-365/email-authentication-dkim-configure'],
    ],

    // These domains belong to a mail service. A visitor who types one means their own address.
    'free' => ['gmail.com', 'googlemail.com', 'yahoo.com', 'ymail.com', 'outlook.com', 'hotmail.com', 'live.com', 'msn.com', 'icloud.com', 'me.com', 'aol.com', 'proton.me', 'protonmail.com', 'gmx.com', 'gmx.de', 'gmx.net', 'web.de', 'mail.com', 'zoho.com', 'yandex.com', 'mail.ru', 'fastmail.com'],

    // The articles below the check, in this order. Only published ones are shown.
    'read' => ['dmarc-quarantine-reject-policy-not-enabled', 'dmarc-none-vs-quarantine-vs-reject', 'spf-too-many-dns-lookups', 'how-to-find-dkim-selector', 'spf-dkim-dmarc-explained-simply'],

    // The official pages behind the rules.
    'sources' => [
        ['RFC 9989, the DMARC standard of 2026', 'https://www.rfc-editor.org/rfc/rfc9989.html'],
        ['RFC 7208, the SPF standard', 'https://www.rfc-editor.org/rfc/rfc7208.html'],
        ['RFC 6376, the DKIM standard', 'https://www.rfc-editor.org/rfc/rfc6376.html'],
        ['Google: Email sender guidelines', 'https://support.google.com/mail/answer/81126'],
        ['Yahoo: Sender best practices', 'https://senders.yahooinc.com/best-practices/'],
        ['Microsoft: Rules for Outlook.com', 'https://techcommunity.microsoft.com/blog/microsoftdefenderforoffice365blog/strengthening-email-ecosystem/4399730'],
    ],
];
