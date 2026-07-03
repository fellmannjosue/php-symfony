<?php
/** Datos propios de este portal: Symfony (demo ligera). */

$FW = [
    'name'    => 'Symfony',
    'tagline' => 'El framework PHP más "enterprise": modular, potente y con configuración explícita. Laravel y otros usan sus componentes por dentro.',
    'accent'  => '#16BDCA',
    'accent2' => '#0EA5A4',
    'site'    => 'https://symfony.com',
    'kind'    => 'Demo ligera',
];

$functions = [
    [
        'icon' => '🧭', 'title' => 'Enrutamiento', 'live' => false,
        'desc' => 'Rutas declaradas con atributos PHP 8 sobre el controlador.',
        'code' => "#[Route('/saludo/{nombre}')]\npublic function saludo(string \$nombre): Response {\n    return new Response(\"Hola \$nombre\");\n}",
    ],
    [
        'icon' => '🎨', 'title' => 'Vistas (Twig)', 'live' => false,
        'desc' => 'Motor de plantillas Twig, limpio y con herencia de layouts.',
        'code' => "{# templates/saludo.html.twig #}\n<h1>Hola {{ nombre }}</h1>\n{% if admin %}<span>Admin</span>{% endif %}",
    ],
    [
        'icon' => '🔌', 'title' => 'API JSON', 'live' => true,
        'desc' => 'Respuestas JSON con el Serializer. Aquí funciona de verdad.',
        'code' => "return \$this->json([\n    'mensaje' => 'Hola Mundo',\n]);",
        'link' => '?fn=api', 'linkText' => 'Probar el endpoint JSON →',
    ],
    [
        'icon' => '✅', 'title' => 'Validación', 'live' => true,
        'desc' => 'Componente Validator con constraints. Aquí se valida un correo real.',
        'code' => "\$errors = \$validator->validate(\n    \$email, new Assert\\Email()\n);",
        'form' => true,
    ],
    [
        'icon' => '🗄️', 'title' => 'ORM Doctrine', 'live' => false,
        'desc' => 'Doctrine ORM (Data Mapper) para persistencia de entidades.',
        'code' => "\$usuarios = \$em->getRepository(User::class)\n    ->findBy(['activo' => true]);",
    ],
];
