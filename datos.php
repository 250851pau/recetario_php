<?php
$recetas = [
    [
        'id' => 1,
        'titulo' => 'Tacos al Pastor Caseros',
        'categoria' => 'Mexicana',
        'tiempo' => '45 min',
        'porciones' => '4 personas',
        'dificultad' => 'Media',
        'imagen' => 'img/tacos.jpg',
        'descripcion' => 'Carne de cerdo marinada en adobo tradicional de achiote y chiles, servida con piña asada, cilantro y cebolla.',
        'ingredientes' => [
            '500g de lomo o pierna de cerdo en láminas delgadas',
            '3 chiles guajillo desvenados e hidratados',
            '1 barra pequeña de pasta de achiote (50g)',
            '1/2 taza de jugo de naranja natural',
            '1 taza de piña picada en cubos',
            'Tortillas de maíz, cilantro fresco, cebolla picada y limones'
        ],
        'pasos' => [
            'Licúa los chiles hidratados con el achiote, jugo de naranja, un diente de ajo, una pizca de comino y sal.',
            'Marina la carne con esta salsa durante al menos 30 minutos en refrigeración.',
            'Asa la carne en un sartén o plancha bien caliente hasta que dore ligeramente y pícala en trozos pequeños.',
            'En el mismo sartén, dora los cubos de piña hasta que caramelicen.',
            'Sirve en tortillas calientes acompañados de piña, cilantro, cebolla y tu salsa favorita.'
        ]
    ],
    [
        'id' => 2,
        'titulo' => 'Pasta Alfredo con Pollo',
        'categoria' => 'Italiana',
        'tiempo' => '30 min',
        'porciones' => '2 personas',
        'dificultad' => 'Fácil',
        'imagen' => 'img/pasta.jpg',
        'descripcion' => 'Fettuccine bañado en una cremosa salsa de queso parmesano y mantequilla con pechuga a la plancha.',
        'ingredientes' => [
            '250g de pasta tipo Fettuccine',
            '1 pechuga de pollo cortada en tiras',
            '1 taza de crema para batir (nata)',
            '1 taza de queso parmesano rallado',
            '2 cucharadas de mantequilla sin sal',
            'Sal, pimienta negra recién molida y perejil fresco'
        ],
        'pasos' => [
            'Cuece la pasta en agua hirviendo con sal según las instrucciones del paquete y reserva.',
            'Sazona el pollo con sal y pimienta, y dóralo en un sartén con un poco de aceite. Retira y reserva.',
            'En el mismo sartén derrite la mantequilla, agrega la crema y cocina a fuego bajo por 3 minutos.',
            'Incorpora el queso parmesano poco a poco moviendo constantemente hasta obtener una salsa homogénea.',
            'Mezcla la pasta y el pollo con la salsa. Sirve caliente con perejil picado encima.'
        ]
    ],
    [
        'id' => 3,
        'titulo' => 'Salmón Glaseado con Miel y Ajo',
        'categoria' => 'Mariscos',
        'tiempo' => '25 min',
        'porciones' => '2 personas',
        'dificultad' => 'Fácil',
        'imagen' => 'img/salmon.jpg',
        'descripcion' => 'Filetes de salmón sellados a la perfección con un glaseado dulce, salado y cítrico.',
        'ingredientes' => [
            '2 filetes de salmón fresco',
            '3 cucharadas de miel de abeja',
            '2 dientes de ajo finamente picados',
            '1 cucharada de salsa de soya',
            'Jugo de medio limón amarillo',
            'Aceite de oliva, sal y pimienta'
        ],
        'pasos' => [
            'Seca bien los filetes de salmón con papel absorbente y salpimienta ambos lados.',
            'Mezcla en un tazón pequeño la miel, el ajo picado, la salsa de soya y el jugo de limón.',
            'Calienta aceite de oliva en un sartén a fuego medio-alto y sella el salmón 4 minutos por lado.',
            'Vierte la mezcla de miel en el sartén y baña el salmón con una cuchara durante 2 minutos hasta que espese.',
            'Sirve inmediatamente acompañado de espárragos salteados o arroz blanco.'
        ]
    ],
    [
        'id' => 4,
        'titulo' => 'Ensalada César con Aderezo Casero',
        'categoria' => 'Saludable',
        'tiempo' => '20 min',
        'porciones' => '3 personas',
        'dificultad' => 'Fácil',
        'imagen' => 'img/ensalada.jpg',
        'descripcion' => 'Lechuga romana crujiente con crutones dorados, lascas de parmesano y el auténtico aderezo cremoso.',
        'ingredientes' => [
            '1 lechuga romana fresca lavada, seca y troceada',
            '1 taza de crutones de pan tostado',
            '1/2 taza de queso parmesano en lascas',
            '3 cucharadas de mayonesa o yogurt griego natural',
            '1 cucharadita de mostaza Dijon',
            '1 diente de ajo machacado, jugo de 1 limón, sal y pimienta'
        ],
        'pasos' => [
            'Para el aderezo, bate la mayonesa, mostaza, ajo, jugo de limón, sal y pimienta hasta emulsionar.',
            'Coloca la lechuga bien seca en una ensaladera amplia.',
            'Agrega la mitad del aderezo y mezcla suavemente para cubrir todas las hojas sin maltratarlas.',
            'Emplata y corona con los crutones, las lascas de queso parmesano y el resto del aderezo.'
        ]
    ],
    [
        'id' => 5,
        'titulo' => 'Brownies de Chocolate Intenso',
        'categoria' => 'Postres',
        'tiempo' => '40 min',
        'porciones' => '8 porciones',
        'dificultad' => 'Media',
        'imagen' => 'img/brownies.jpg',
        'descripcion' => 'Cuadros de chocolate húmedos por dentro y con una capa crujiente y brillante por fuera.',
        'ingredientes' => [
            '200g de chocolate semiamargo troceado',
            '150g de mantequilla sin sal',
            '1 taza de azúcar estándar',
            '3 huevos a temperatura ambiente',
            '1/2 taza de harina de trigo',
            '1/4 taza de cacao en polvo sin azúcar y una pizca de sal'
        ],
        'pasos' => [
            'Precalienta el horno a 180°C y cubre un molde cuadrado con papel encerado.',
            'Derrite el chocolate junto con la mantequilla a baño maría o en intervalos cortos en el microondas.',
            'Bate los huevos con el azúcar hasta que dupliquen su volumen y agrega el chocolate tibio.',
            'Incorpora la harina, el cacao y la sal tamizados con movimientos envolventes.',
            'Hornea durante 25 minutos exactos para que queden húmedos en el centro. Deja enfriar antes de cortar.'
        ]
    ]
];
?>