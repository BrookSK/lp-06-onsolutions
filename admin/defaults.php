<?php
// Padrões desta LP (versionado). O que for salvo no painel fica em admin/data/config.php.
$json = <<<'JSON'
{
  "site": {
    "name": "ON Solutions Brasil",
    "url": "https://onsolutionsbrasil.com.br/lp/dashboard-bi/",
    "lang": "pt-BR",
    "locale": "pt_BR"
  },
  "seo": {
    "title": "Dashboards e BI para Empresas | ON Solutions Brasil",
    "description": "Dashboards e BI com os números da sua empresa em tempo real, no computador e no celular, para decidir com dados e não com palpite. Peça orçamento.",
    "keywords": "dashboard bi, business intelligence, dashboards para empresas, painel de indicadores, power bi, bi sob medida, relatórios gerenciais, análise de dados",
    "author": "ON Solutions Brasil",
    "robots_index": true,
    "robots_follow": true,
    "max_snippet": true,
    "hreflang": true,
    "legal_robots": "noindex,follow",
    "og_title": "Dashboards e BI para Empresas | ON Solutions Brasil",
    "og_description": "Dashboards e BI com os números da sua empresa em tempo real, no computador e no celular, para decidir com dados e não com palpite. Peça orçamento.",
    "og_image": "og-image.png",
    "og_image_alt": "Dashboards e BI | ON Solutions Brasil",
    "og_image_wide": true
  },
  "schema": {
    "enabled": true,
    "org_name": "ON Solutions Brasil",
    "org_url": "https://onsolutionsbrasil.com.br/",
    "org_logo": "logo.png",
    "phone": "+55 11 97224-3329",
    "contact_phone": "+55 11 97224-3329",
    "email": "contato@onsolutionsbrasil.com.br",
    "country": "BR",
    "service_name": "Dashboards e BI",
    "service_type": "Business Intelligence",
    "area_served": "Brasil",
    "faq": true
  },
  "contact": {
    "wa_number": "5511972243329",
    "wa_display": "(11) 97224-3329",
    "email": "contato@onsolutionsbrasil.com.br",
    "append_origin": true,
    "display_orig": "(11) 97224-3329",
    "email_orig": "contato@onsolutionsbrasil.com.br"
  },
  "smtp": {
    "port": "587",
    "secure": "tls",
    "from_name": "ON Solutions Brasil",
    "from_email": "contato@onsolutionsbrasil.com.br",
    "reply_to": "contato@onsolutionsbrasil.com.br",
    "notify_to": "contato@onsolutionsbrasil.com.br"
  },
  "sitemap": {
    "enabled": true
  },
  "admin": {
    "user": "admin",
    "hash": "$2y$12$SAGH9yrvsjcq9ebLUgIDK.Q0Hc5mPqH3lfV2SlCEqSdvHD7eq03AO"
  }
}
JSON;
return json_decode($json, true);
