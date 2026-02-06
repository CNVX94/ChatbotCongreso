<?php

return [
    // Saludos y despedidas
    [
        'keywords' => ['hola', 'buenos dias', 'buenas tardes', 'hey', 'inicio'],
        'answer' => '¡Hola! Soy el asistente virtual del Congreso de Matemáticas. ¿En qué puedo ayudarte? 😊'
    ],
    [
        'keywords' => ['gracias', 'adios', 'bye', 'hasta luego'],
        'answer' => '¡De nada! Que tengas un excelente día. Si tienes más dudas sobre el congreso, aquí estaré. 👋'
    ],

    // Registro de ponencia oral
    [
        'keywords' => ['registrar ponencia', 'registro ponencia', 'ponencia oral', 'como registro ponencia'],
        'answer' => 'El registro de ponencias orales consta de tres procesos: 1) El resumen, 2) El extenso, y 3) El vídeo de la exposición. Cada uno debe ser registrado en el sitio del Congreso para ser evaluado por el Comité correspondiente.'
    ],

    // Elementos del resumen para ponencia oral
    [
        'keywords' => ['resumen ponencia', 'elementos resumen', 'como hacer resumen', 'resumen oral'],
        'answer' => 'El resumen de ponencia debe contener: Título (máx. 15 palabras), Categoría, Contenido (máx. 250 palabras con objetivo, sustento teórico, metodología y resultados), Referencias en estilo APA 7ma ed., y Nombre del autor (máx. 5 integrantes). Las categorías disponibles son: EN (TIC e IA), ID (Innovación didáctica), IP (Investigación), EA (Evaluación) y AP (Aplicación con otras disciplinas).'
    ],

    // Elementos del extenso para ponencia oral
    [
        'keywords' => ['extenso ponencia', 'trabajo extenso', 'como hacer extenso', 'entregar extenso'],
        'answer' => 'Para entregar el extenso de ponencia oral necesitas: 1) Tener aprobado el resumen, 2) Que el autor del resumen sea quien envíe el extenso, 3) Revisar la guía de autores, 4) Usar la plantilla oficial del congreso, 5) Acceder al "Registro de trabajos" para adjuntar archivos, y 6) Respetar la fecha límite. Los coautores no pueden registrar o modificar extensos.'
    ],

    // Video para ponencia oral
    [
        'keywords' => ['video ponencia', 'requisitos video', 'como hacer video', 'formato video ponencia'],
        'answer' => 'El video de ponencia debe: No exceder 50 MB, formato .mp4 (H.264), resolución 1280x720 a 24 fps, duración entre 10-15 minutos. Nombre del archivo: clave de ponencia + nombre del autor (ej: POSM001-PedroGarciaMendoza). Súbelo a OneDrive/Drive y comparte el URL a 18congresomatematicas@cuautitlan.unam.mx. Debe incluir: título, autores, institución, introducción, problemática, objetivos, metodología, resultados y conclusiones.'
    ],

    // Registro de cartel
    [
        'keywords' => ['registrar cartel', 'registro cartel', 'como registro cartel'],
        'answer' => 'El registro de carteles consta de dos procesos: 1) El resumen y 2) El cartel. Ambos deben ser registrados en el sitio del congreso para ser evaluados por el comité evaluador.'
    ],

    // Resumen de cartel
    [
        'keywords' => ['resumen cartel', 'como hacer resumen cartel', 'elementos resumen cartel'],
        'answer' => 'El resumen del cartel debe contener: Título (máx. 15 palabras), Categoría (EN, ID, IP, EA o AP), Contenido (máx. 150 palabras con objetivo, sustento teórico, metodología y resultados), Bibliografía en APA 7ma ed., y Nombre del autor (máx. 5 integrantes). Puedes participar con máximo 2 carteles.'
    ],

    // Elaborar cartel
    [
        'keywords' => ['elaborar cartel', 'como hacer cartel', 'secciones cartel', 'formato cartel'],
        'answer' => 'El cartel debe incluir: Encabezado, Resumen, Palabras clave, Introducción, Metodología, Resultados, Conclusiones y Referencias APA. Elementos: Logo del congreso e institución, título centrado (máx. 15 palabras), máx. 5 autores, máx. 500 palabras, máx. 4 imágenes/figuras/tablas numeradas. El tipo de letra es a elección del autor.'
    ],

    // Registro de taller
    [
        'keywords' => ['registrar taller', 'registro taller', 'como registro taller', 'propuesta taller'],
        'answer' => 'Los talleres constan de 2 sesiones de 2 horas cada una. La propuesta debe contener: Título (máx. 15 palabras), Contenido (máx. 250 palabras con objetivo, actividades y logros), Materiales y software necesario (máx. 100 palabras), y Autor con máximo 2 coautores. Un autor solo puede participar en un taller. Las constancias son individuales.'
    ],

    // Prototipo robótico o IA - registro
    [
        'keywords' => ['prototipo robotico', 'aplicacion inteligencia artificial', 'registrar prototipo', 'registro ia', 'robot'],
        'answer' => 'El registro de prototipo robótico o aplicación de IA consta de: 1) El resumen y 2) Vídeo demostrativo. Regístrate en: https://docs.google.com/forms/d/1bSOyzU3lTZZLnRJEAITicbgY89LuVCLbxh4MpJ2D-Hg/viewform?edit_requested=true'
    ],

    // Resumen prototipo/IA
    [
        'keywords' => ['resumen prototipo', 'resumen ia', 'elementos resumen robot', 'categorias prototipo'],
        'answer' => 'El resumen debe contener: Título (máx. 15 palabras), Categoría, Contenido (máx. 250 palabras con objetivo, estado del arte, metodología y resultados), Referencias APA, y 3 participantes (alumnos requieren asesor docente). Categorías IA: Machine Learning (ML), Chat bot (CB). Categorías Robótica: Robots de asistencia (RS), Robots móviles (RM).'
    ],

    // Video prototipo/IA
    [
        'keywords' => ['video prototipo', 'video ia', 'requisitos video robot', 'formato video prototipo'],
        'answer' => 'El video debe: No exceder 300 MB, formato .mp4, resolución 1280x720 fps. Nombre: categoría-nombreautor (ej: RS-PerlaEstradaLopez). Incluir: plantilla PowerPoint del Congreso, temática, objetivo, sustento teórico, metodología, resultados, conclusiones y bibliografía APA. Súbelo a Drive/OneDrive y comparte el URL en el formulario de registro.'
    ],

    // Fechas prototipo/IA
    [
        'keywords' => ['fechas prototipo', 'fechas ia', 'cuando entregar prototipo', 'plazo robot'],
        'answer' => 'Fechas para prototipos robóticos/IA: Recepción de resúmenes: 3-14 de marzo. Evaluación: 17-21 de marzo. Recepción de videos: 24 de marzo al 4 de abril.'
    ],

    // Costos
    [
        'keywords' => ['precio', 'costo', 'cuanto cuesta', 'pago', 'costo alumno', 'costo profesor'],
        'answer' => 'Costos para prototipos/IA: Alumnos $250 MXN, Profesores $1500 MXN. Para pagar: solicita ficha referenciada a altamira@unam.mx especificando el monto. Para factura, envía datos fiscales al mismo correo (solo factura depósitos del mes corriente). También puedes pagar en las cajas del plantel.'
    ],

    // Constancias
    [
        'keywords' => ['constancia', 'certificado', 'como obtener constancia', 'tipos constancia'],
        'answer' => 'Las constancias son individuales (autor y coautores deben exponer y pagar). Tipos: Asistencia al congreso, Presentación de ponencia (extenso y video aprobados), Publicación en memorias ISSN, Participación en concurso de carteles, Ganador de carteles (1°, 2°, 3° lugar), Exposición de prototipo, Presentación de taller (ponentes), Participación en taller (asistentes que cursen los 2 días).'
    ],

    // Categorías generales
    [
        'keywords' => ['categorias', 'tipos de categoria', 'en que categoria', 'areas tematicas'],
        'answer' => 'Las categorías para ponencias y carteles son: EN (Enseñanza con TIC e IA), ID (Innovación didáctica), IP (Investigación del proceso de enseñanza), EA (Evaluación del aprendizaje), AP (Aplicación con otras disciplinas). Para prototipos: ML (Machine Learning), CB (Chatbot), RS (Robots de asistencia), RM (Robots móviles).'
    ],

    // Límites de participación
    [
        'keywords' => ['cuantos trabajos', 'limite trabajos', 'maximo ponencias', 'cuantas ponencias'],
        'answer' => 'Puedes participar con máximo 5 trabajos como autor o coautor: hasta 3 ponencias, hasta 2 carteles, y 1 taller. Para prototipos robóticos/IA se permiten 3 participantes por trabajo.'
    ],

    // Formato APA
    [
        'keywords' => ['apa', 'referencias', 'citas', 'bibliografia', 'formato referencias'],
        'answer' => 'Todas las citas y referencias deben estar en formato APA 7ma edición en inglés. Esto aplica para resúmenes, extensos, carteles, prototipos y todos los trabajos del congreso.'
    ],

    // Contacto
    [
        'keywords' => ['contacto', 'email', 'correo', 'comunicarme'],
        'answer' => 'Para dudas sobre el congreso puedes escribir a: 18congresomatematicas@cuautitlan.unam.mx. Para pagos y fichas referenciadas: altamira@unam.mx'
    ]
];
