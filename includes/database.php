<?php
function crearPostsDeEjemplo() {
    $postsEjemplo = [
        [
            'titulo' => 'Cómo Creé Mi Primer Blog en PHP Desde Cero',
            'contenido' => 'En este artículo comparto mi journey aprendiendo PHP y cómo construí este blog completamente funcional usando solo PHP vanilla. Aprenderás sobre: estructuras de archivos, manejo de formularios, seguridad básica y deployment. PHP sigue siendo una tecnología poderosa en 2024, especialmente para proyectos rápidos y educational purposes.',
            'fecha' => date('Y-m-d H:i:s', strtotime('-2 days'))
        ],
        [
            'titulo' => 'Top 5 Características de PHP 8.3 Que Debes Conocer',
            'contenido' => 'PHP continúa evolucionando. En esta versión encontramos: typed class constants, dynamic class constant fetch, y mejoras en el garbage collector. Estas features hacen que PHP sea más robusto y type-safe, compitiendo directamente con lenguajes más modernos.',
            'fecha' => date('Y-m-d H:i:s', strtotime('-1 day'))
        ],
        [
            'titulo' => 'Por Qué PHP Sigue Dominando la Web en 2024',
            'contenido' => 'Statísticas recientes muestran que PHP powers más del 75% de todos los websites. Con frameworks como Laravel y Symfony, PHP se ha reinventado completamente. En este análisis profundizo en las razones detrás de su longevidad y por qué sigue siendo una excelente choice para developers.',
            'fecha' => date('Y-m-d H:i:s')
        ]
    ];

    foreach ($postsEjemplo as $post) {
        guardarPost($post['titulo'], $post['contenido']);
    }
}

function obtenerPosts() {
    $posts = [];
    
    if (!is_dir('posts')) {
        mkdir('posts', 0777, true);
        crearPostsDeEjemplo();
    }
    
    $archivos = glob('posts/*.txt');
    
    if (empty($archivos)) {
        crearPostsDeEjemplo();
        $archivos = glob('posts/*.txt');
    }
    
    foreach ($archivos as $archivo) {
        $contenido = file_get_contents($archivo);
        $data = json_decode($contenido, true);
        if ($data) {
            $posts[] = $data;
        }
    }
    
    usort($posts, function($a, $b) {
        return strtotime($b['fecha']) - strtotime($a['fecha']);
    });
    
    return $posts;
}

function guardarPost($titulo, $contenido) {
    if (!is_dir('posts')) {
        mkdir('posts', 0777, true);
    }
    
    $nombreArchivo = 'posts/' . uniqid() . '_' . str_replace(' ', '_', $titulo) . '.txt';
    $data = [
        'titulo' => $titulo,
        'contenido' => $contenido,
        'fecha' => date('Y-m-d H:i:s')
    ];
    file_put_contents($nombreArchivo, json_encode($data));
    return true;
}
?>