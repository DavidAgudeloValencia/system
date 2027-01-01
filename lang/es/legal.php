<?php

return [
    'common' => [
        'kicker' => 'LEGAL / SYSTEMFORMS',
        'updated_label' => 'ÚLTIMA ACTUALIZACIÓN',
        'updated' => '1 DE ENERO DE 2027',
        'version' => 'VERSIÓN 1.0',
        'back_home' => '← VOLVER AL INICIO',
        'index_title' => 'CONTENIDO',
        'other_docs' => 'DOCUMENTOS LEGALES',
        'contact_fallback' => '¿Tienes dudas sobre este documento? Escríbenos a',
        'operator' => 'OPERADO POR DAVID AGUDELO VALENCIA · COLOMBIA',
        'labels' => [
            'terms' => 'TÉRMINOS',
            'privacy' => 'PRIVACIDAD',
            'cookies' => 'COOKIES',
            'notice' => 'AVISO LEGAL',
        ],
        'titles' => [
            'terms' => 'Términos y Condiciones',
            'privacy' => 'Política de Privacidad',
            'cookies' => 'Política de Cookies',
            'notice' => 'Aviso Legal',
        ],
    ],

    'documents' => [
        'terms' => [
            'number' => '001',
            'label' => 'TÉRMINOS Y CONDICIONES',
            'title' => 'términos y condiciones.',
            'summary' => 'Estas condiciones regulan el acceso y uso de SystemForms, una plataforma gratuita para crear, publicar y analizar encuestas anónimas. Al crear una cuenta o usar el servicio aceptas lo aquí descrito.',
            'sections' => [
                [
                    'title' => 'Objeto y aceptación',
                    'paragraphs' => [
                        'SystemForms (“la Plataforma”) es una aplicación web operada por David Agudelo Valencia (“SystemForms”, “nosotros”), persona natural ubicada en Colombia y contactable en david.agudelo.valencia@gmail.com.',
                        'El servicio permite a personas registradas crear encuestas, publicarlas mediante enlaces públicos y consultar sus resultados; las personas encuestadas pueden responder sin crear una cuenta.',
                        'Al registrarte, acceder o utilizar la Plataforma aceptas estos Términos y Condiciones junto con la Política de Privacidad y la Política de Cookies. Si no estás de acuerdo, no uses el servicio. Debes ser mayor de 18 años o contar con capacidad legal para contratar; los menores de edad requieren autorización de su representante legal.',
                    ],
                ],
                [
                    'title' => 'Descripción del servicio y límites',
                    'paragraphs' => [
                        'El servicio es gratuito y se presta en la modalidad “tal cual” y “según disponibilidad”. No garantizamos que esté libre de errores ni que opere de forma ininterrumpida.',
                        'Para mantener la sostenibilidad y la seguridad aplicamos límites conocidos de antemano:',
                    ],
                    'items' => [
                        'Hasta 10 encuestas activas por usuario.',
                        'Hasta 30 preguntas por encuesta y 10 opciones por pregunta.',
                        'Hasta 500 respuestas por encuesta.',
                        'Vigencia máxima de 30 días por encuesta.',
                        'Tras el vencimiento hay 7 días de gracia para consultar o exportar resultados; después la encuesta y sus respuestas se eliminan automáticamente mediante un proceso programado que se ejecuta cada hora.',
                    ],
                ],
                [
                    'title' => 'Cuenta, seguridad y eliminación',
                    'paragraphs' => [
                        'Eres responsable de mantener la confidencialidad de tus credenciales y de toda actividad realizada desde tu cuenta. Recomendamos usar una contraseña robusta y activar la autenticación en dos pasos cuando esté disponible.',
                        'Puedes eliminar tu cuenta desde la configuración de tu perfil. La eliminación es irreversible y borra en cascada tus encuestas y las respuestas asociadas.',
                        'Podemos suspender o cancelar cuentas ante uso abusivo, fraude, suplantación o incumplimiento de estos Términos, sin perjuicio de las acciones legales que correspondan.',
                    ],
                ],
                [
                    'title' => 'Responsabilidad del creador de encuestas',
                    'paragraphs' => [
                        'Quien crea una encuesta es el único responsable del contenido, la finalidad, la legalidad y la base de legitimación de la misma, así como del tratamiento de datos personales que realice a través de sus preguntas.',
                        'Si una encuesta recoge datos personales (identificación, contacto, salud, datos sensibles, información de menores, etc.), el creador debe informar previamente a los encuestados y obtener las autorizaciones exigidas por la normativa aplicable. SystemForms actúa únicamente como proveedor tecnológico de alojamiento y procesamiento.',
                        'Está prohibido crear encuestas para phishing, suplantación de identidad, acoso, discriminación, contenido sexual con menores, actividades ilícitas o recolección de datos sensibles sin cumplir la ley.',
                    ],
                ],
                [
                    'title' => 'Respuestas anónimas y limitaciones técnicas',
                    'paragraphs' => [
                        'Las respuestas se reciben mediante enlaces públicos con tokens difíciles de adivinar. No solicitamos nombre, correo electrónico ni cuenta a la persona encuestada, y no asociamos la respuesta con su identidad.',
                        'Aplicamos medidas anti-bot y anti-duplicados sin almacenar datos personales (campo honeypot, tiempo mínimo de llenado firmado y hash HMAC del token de envío). Sin embargo, no podemos garantizar que una persona responda una sola vez: podría hacerlo desde distintos navegadores o dispositivos.',
                        'El creador no debe intentar reidentificar a las personas encuestadas ni usar las respuestas para finalidades distintas de las informadas.',
                    ],
                ],
                [
                    'title' => 'Conducta prohibida',
                    'paragraphs' => [
                        'Al usar la Plataforma te comprometes a no:',
                    ],
                    'items' => [
                        'Acceder o intentar acceder a encuestas, cuentas o datos de otros usuarios.',
                        'Eludir, desactivar o vulnerar las medidas de seguridad, límites de tasa o controles anti-bot.',
                        'Automatizar la creación masiva de cuentas, encuestas o respuestas.',
                        'Introducir malware, código dañino o interferir con el funcionamiento del servicio.',
                        'Usar la Plataforma para fines ilícitos o para vulnerar derechos de terceros.',
                    ],
                ],
                [
                    'title' => 'Propiedad intelectual',
                    'paragraphs' => [
                        'La Plataforma (código, diseño, marca, textos, interfaz y elementos gráficos) es propiedad de David Agudelo Valencia o se utiliza con autorización. Estos Términos no te ceden derecho alguno sobre ella; únicamente te otorgamos una licencia limitada, no exclusiva, revocable y no transferible para usarla conforme a lo aquí pactado.',
                        'Las encuestas y sus respuestas pertenecen a sus respectivos creadores y encuestados. El creador concede a SystemForms una licencia técnica limitada para alojar, procesar y mostrar ese contenido con el único propósito de prestar el servicio.',
                    ],
                ],
                [
                    'title' => 'Disponibilidad y limitación de responsabilidad',
                    'paragraphs' => [
                        'No garantizamos disponibilidad continua, ausencia de errores ni conservación indefinida de la información: las encuestas y respuestas se eliminan automáticamente según los plazos indicados. Te recomendamos exportar tus resultados en CSV antes del vencimiento.',
                        'En la máxima medida permitida por la ley, no seremos responsables por daños indirectos, lucro cesante, pérdida de datos o respuestas, ni por el uso que terceros hagan de los resultados.',
                        'Nada en esta sección excluye la responsabilidad por dolo o culpa grave ni afecta derechos irrenunciables que la ley reconozca a los consumidores.',
                    ],
                ],
                [
                    'title' => 'Enlaces y servicios de terceros',
                    'paragraphs' => [
                        'La Plataforma puede enlazar sitios externos (por ejemplo, LinkedIn) y se apoya en proveedores de infraestructura como Laravel Cloud y en el servicio de fuentes tipográficas fonts.bunny.net. Algunas páginas muestran anuncios servidos por Google AdSense (Google LLC), un servicio de publicidad de terceros con sus propias políticas. No controlamos los contenidos ni las políticas de terceros; su uso se rige por sus propias condiciones.',
                    ],
                ],
                [
                    'title' => 'Modificaciones y suspensión del servicio',
                    'paragraphs' => [
                        'Podemos actualizar estos Términos publicando la versión vigente con su fecha en esta página. El uso continuado del servicio después de una modificación implica su aceptación; si no estás de acuerdo, debes dejar de usarlo.',
                        'Podemos suspender o finalizar el servicio, total o parcialmente, por mantenimiento, razones de seguridad, causas de fuerza mayor o decisión operativa. Al ser un servicio gratuito, procura conservar copias de tus resultados.',
                    ],
                ],
                [
                    'title' => 'Ley aplicable y resolución de conflictos',
                    'paragraphs' => [
                        'Estos Términos se rigen por las leyes de la República de Colombia. Antes de acudir a instancias judiciales, te invitamos a escribirnos para buscar una solución amistosa.',
                        'Cualquier controversia se someterá a los jueces competentes de Colombia. Cuando resulte aplicable, los consumidores podrán acudir a la Superintendencia de Industria y Comercio.',
                    ],
                ],
                [
                    'title' => 'Contacto',
                    'paragraphs' => [
                        'Para consultas sobre estos Términos escribe a david.agudelo.valencia@gmail.com con el asunto “Legal – Términos”, o contacta al responsable a través de LinkedIn (linkedin.com/in/david-agudelo-valencia).',
                    ],
                ],
            ],
        ],

        'privacy' => [
            'number' => '002',
            'label' => 'POLÍTICA DE PRIVACIDAD',
            'title' => 'política de privacidad.',
            'summary' => 'Explicamos qué datos tratamos en SystemForms, con qué finalidades, con quién los compartimos, cuánto tiempo los conservamos y cómo puedes ejercer tus derechos como titular.',
            'sections' => [
                [
                    'title' => 'Responsable del tratamiento',
                    'paragraphs' => [
                        'El responsable del tratamiento es David Agudelo Valencia, persona natural con domicilio en Colombia, operador de SystemForms. Canal de atención y protección de datos: david.agudelo.valencia@gmail.com.',
                    ],
                ],
                [
                    'title' => 'Marco legal y principios',
                    'paragraphs' => [
                        'Tratamos los datos personales conforme a la Ley 1581 de 2012, el Decreto 1377 de 2013 (compilado en el Decreto 1074 de 2015) y demás normas colombianas sobre protección de datos personales.',
                        'Aplicamos los principios de finalidad, necesidad, proporcionalidad, minimización, calidad, seguridad, transparencia y responsabilidad demostrada. Para las encuestas públicas aplicamos minimización estricta: no pedimos datos de identificación a quien responde.',
                    ],
                ],
                [
                    'title' => 'Datos de usuarios registrados (creadores)',
                    'paragraphs' => [
                        'Cuando creas una cuenta tratamos: nombre, correo electrónico, contraseña almacenada como hash, preferencia de idioma, fecha de registro y de aceptación de los términos, y datos técnicos mínimos de sesión (cookies necesarias, dirección IP en los registros de seguridad). Si activas funciones opcionales como la autenticación en dos pasos, trataremos los datos necesarios para ellas.',
                        'Finalidades: crear y administrar tu cuenta, autenticarte, garantizar la seguridad de la Plataforma, aplicar límites de uso, brindar soporte, atender requerimientos legales y enviar comunicaciones estrictamente relacionadas con el servicio.',
                        'Base del tratamiento: la ejecución de la relación contractual derivada de estos Términos, tu consentimiento cuando corresponda y el cumplimiento de obligaciones legales.',
                    ],
                ],
                [
                    'title' => 'Datos de personas encuestadas (respuestas)',
                    'paragraphs' => [
                        'Responder una encuesta no requiere cuenta. No solicitamos nombre, correo electrónico ni teléfono, y no vinculamos la respuesta con la identidad de quien responde.',
                        'Almacenamos las respuestas en formato JSON, la fecha y hora de envío y un hash HMAC del token de envío aleatorio que se utiliza únicamente para prevenir envíos duplicados; este hash no es reversible ni permite identificar a la persona.',
                        'No almacenamos tu dirección IP junto con las respuestas. La IP se usa de forma transitoria en la memoria caché para limitar abusos (máximo de vistas y envíos por minuto) y puede quedar en registros técnicos del servidor (logs) por seguridad y diagnóstico durante un periodo limitado.',
                        'Las preguntas las define cada creador. No envíes datos sensibles, financieros o innecesarios si no has sido informado de su finalidad.',
                    ],
                ],
                [
                    'title' => 'Cookies y tecnologías similares',
                    'paragraphs' => [
                        'Usamos cookies necesarias para la sesión, la protección CSRF y la preferencia de idioma, además de cookies e identificadores de publicidad de Google AdSense (Google LLC), que pueden usar datos como tu dirección IP, tipo de navegador y páginas visitadas para mostrar anuncios y medir su rendimiento. Google AdSense no recibe el contenido de tus respuestas ni puede acceder a los campos del formulario. Consulta la Política de Cookies para el detalle y para saber cómo desactivar la personalización de anuncios.',
                    ],
                ],
                [
                    'title' => 'Conservación de la información',
                    'paragraphs' => [
                        'Cuenta: mientras permanezca activa. Si eliminas tu cuenta, se borran tus encuestas y respuestas asociadas en cascada.',
                        'Encuestas y respuestas: vigencia máxima de 30 días, más 7 días de gracia para consulta y exportación. Al finalizar ese plazo se eliminan automáticamente mediante la tarea programada surveys:purge-expired, que se ejecuta cada hora.',
                        'Sesiones y caché: la sesión expira tras 120 minutos de inactividad y la caché pública de encuestas dura hasta 300 segundos.',
                        'Registros técnicos y copias operativas del proveedor de infraestructura: se conservan por el tiempo limitado que este maneje por razones de seguridad, disponibilidad y respaldo.',
                    ],
                ],
                [
                    'title' => 'Encargados y transferencias internacionales',
                    'paragraphs' => [
                        'Para operar el servicio nos apoyamos en proveedores que actúan como encargados del tratamiento: Laravel Cloud (alojamiento de la aplicación y base de datos, con servidores fuera de Colombia, típicamente en Estados Unidos), fonts.bunny.net (entrega de fuentes tipográficas), GitHub (alojamiento del código) y el proveedor de correo transaccional que se configure para notificaciones. La publicidad es servida por Google AdSense (Google LLC), que actúa como tercero independiente y trata datos técnicos y de uso según sus propias políticas.',
                        'Al utilizar la Plataforma autorizas las transferencias internacionales estrictamente necesarias para la operación del servicio, conforme al artículo 26 de la Ley 1581 de 2012. Aplicamos medidas técnicas y contractuales razonables para proteger la información.',
                    ],
                ],
                [
                    'title' => 'Medidas de seguridad',
                    'paragraphs' => [
                        'Implementamos HTTPS en todas las comunicaciones, hash seguro de contraseñas, aislamiento por usuario mediante políticas de autorización, validación en servidor, límites de tasa, tokens públicos no adivinables, campos honeypot y control de tamaño de las peticiones. Ningún sistema es completamente seguro, por lo que no podemos garantizar seguridad absoluta.',
                    ],
                ],
                [
                    'title' => 'Tus derechos como titular',
                    'paragraphs' => [
                        'De acuerdo con la Ley 1581 de 2012 tienes derecho a conocer, actualizar y rectificar tus datos; solicitar prueba de la autorización; ser informado sobre su uso; revocar la autorización o pedir la supresión cuando no se trate conforme a la ley; acceder de forma gratuita a tus datos; y presentar quejas ante la Superintendencia de Industria y Comercio.',
                        'Para ejercerlos escríbenos a david.agudelo.valencia@gmail.com con el asunto “Datos personales”, indicando tu nombre, documento de identidad, petición concreta y datos de contacto. Atenderemos consultas dentro de los 15 días hábiles siguientes y reclamos dentro de los 15 días hábiles siguientes, prorrogables por 8 días hábiles adicionales informando el motivo, conforme a la normativa vigente.',
                        'Si no quedas satisfecho, puedes presentar una queja ante la Superintendencia de Industria y Comercio (www.sic.gov.co).',
                    ],
                ],
                [
                    'title' => 'Menores de edad',
                    'paragraphs' => [
                        'La creación de cuentas está dirigida a mayores de 18 años o personas con capacidad legal. No recolectamos intencionalmente datos de menores de edad. Si un creador dirige una encuesta a menores, debe contar con la autorización de sus representantes legales.',
                    ],
                ],
                [
                    'title' => 'Cambios a esta política',
                    'paragraphs' => [
                        'Podemos actualizar esta política para reflejar cambios normativos u operativos. Publicaremos la versión vigente con su fecha de actualización en esta página; los cambios sustanciales se comunicarán también en la Plataforma.',
                        'Para cualquier duda sobre privacidad o protección de datos, contáctanos en david.agudelo.valencia@gmail.com.',
                    ],
                ],
            ],
        ],

        'cookies' => [
            'number' => '003',
            'label' => 'POLÍTICA DE COOKIES',
            'title' => 'política de cookies.',
            'summary' => 'Qué cookies y almacenamiento técnico utiliza SystemForms, para qué sirven y cómo puedes controlarlas. Incluye cookies técnicas y publicidad de Google AdSense.',
            'sections' => [
                [
                    'title' => 'Qué son las cookies',
                    'paragraphs' => [
                        'Las cookies son pequeños archivos que el navegador almacena cuando visitas un sitio web. Permiten recordar información entre peticiones, como si iniciaste sesión o el idioma que elegiste. También existen tecnologías similares, como el almacenamiento local del navegador o las cookies de sesión del servidor.',
                    ],
                ],
                [
                    'title' => 'Cookies que utilizamos',
                    'paragraphs' => [
                        'SystemForms usa únicamente cookies técnicas necesarias para su funcionamiento:',
                    ],
                    'items' => [
                        'systemforms_session — cookie de sesión de Laravel: mantiene tu inicio de sesión, mensajes temporales, la preferencia de idioma y el token de seguridad. Expira tras 120 minutos de inactividad, salvo que marques “Recordarme”.',
                        'XSRF-TOKEN — cookie de protección contra falsificación de peticiones (CSRF) usada por los formularios. Duración aproximada: 2 horas.',
                        'remember_web_* — cookie opcional que solo se crea si marcas “Recordarme” al iniciar sesión; permite mantener la sesión por un periodo prolongado (hasta 400 días) hasta que cierres sesión o la elimines.',
                        'Preferencia de idioma (ES/EN) — se guarda en la sesión del servidor; no se instala una cookie adicional de seguimiento.',
                    ],
                ],
                [
                    'title' => 'Finalidades y base legal',
                    'paragraphs' => [
                        'Estas cookies son estrictamente necesarias para prestar el servicio solicitado (iniciar sesión, proteger los formularios, recordar el idioma) y para la seguridad de la Plataforma. Las cookies opcionales de “Recordarme” solo se activan si tú lo eliges.',
                    ],
                ],
                [
                    'title' => 'Cookies y servicios de terceros',
                    'paragraphs' => [
                        'Usamos cookies técnicas necesarias y, en las páginas que muestran anuncios, cookies e identificadores de Google AdSense (Google LLC). La tipografía se carga desde fonts.bunny.net, un servicio que no instala cookies de seguimiento; como cualquier solicitud de recursos externos, ese proveedor puede recibir tu dirección IP para entregar las fuentes.',
                    ],
                ],
                [
                    'title' => 'Publicidad de Google AdSense',
                    'paragraphs' => [
                        'En la portada y en la página pública de cada encuesta podemos mostrar anuncios servidos por Google AdSense. Para entregar y medir esos anuncios, Google puede usar cookies propias (como IDE o cookies de DoubleClick), identificadores del dispositivo y datos técnicos como tu dirección IP, navegador, idioma y páginas visitadas. Los anuncios se muestran en bloques separados del contenido y nunca tapan el formulario ni impiden responder.',
                        'Google puede mostrar anuncios personalizados según tus visitas a este u otros sitios. Puedes desactivar la personalización de anuncios en https://adssettings.google.com y consultar cómo usa Google los datos en https://policies.google.com/technologies/partner-sites. Si bloqueas estas cookies en tu navegador, los anuncios pueden dejar de mostrarse o no ser personalizados.',
                        'Google AdSense no tiene acceso a los datos que escribes dentro de una encuesta ni a los resultados que guarda SystemForms; el script de anuncios solo conoce la página pública que estás viendo y datos técnicos de tu navegador.',
                    ],
                ],
                [
                    'title' => 'Cómo gestionar o deshabilitar cookies',
                    'paragraphs' => [
                        'Puedes bloquear o eliminar cookies desde la configuración de tu navegador (Chrome, Firefox, Safari, Edge u otros). Ten en cuenta que deshabilitar las cookies necesarias impedirá iniciar sesión y usar el panel, aunque responder encuestas públicas sigue funcionando sin iniciar sesión (requiere la cookie de seguridad del formulario).',
                        'Si cierras sesión o borras las cookies de tu navegador, se eliminará la información de sesión almacenada en tu equipo.',
                    ],
                ],
                [
                    'title' => 'Cambios y contacto',
                    'paragraphs' => [
                        'Podemos actualizar esta Política de Cookies cuando cambien las tecnologías utilizadas; publicaremos la versión vigente con su fecha en esta página. Para dudas escribe a david.agudelo.valencia@gmail.com.',
                    ],
                ],
            ],
        ],

        'notice' => [
            'number' => '004',
            'label' => 'AVISO LEGAL',
            'title' => 'aviso legal.',
            'summary' => 'Información general del titular y del sitio web SystemForms, condiciones de acceso, propiedad intelectual y responsabilidad sobre contenidos y enlaces.',
            'sections' => [
                [
                    'title' => 'Identificación del titular',
                    'paragraphs' => [
                        'Titular y operador del sitio: David Agudelo Valencia, persona natural, con domicilio en Colombia. Correo electrónico de contacto: david.agudelo.valencia@gmail.com. Perfil profesional: linkedin.com/in/david-agudelo-valencia.',
                        'Nombre del servicio: SystemForms.',
                    ],
                ],
                [
                    'title' => 'Objeto del sitio',
                    'paragraphs' => [
                        'SystemForms es una plataforma web que permite crear encuestas anónimas, publicarlas mediante enlaces públicos y consultar resultados, con límites de uso y caducidad automática. El sitio tiene carácter informativo y operativo; el uso del servicio se rige además por los Términos y Condiciones y la Política de Privacidad.',
                    ],
                ],
                [
                    'title' => 'Acceso y uso del sitio',
                    'paragraphs' => [
                        'El acceso al sitio es gratuito y no requiere registro para consultar la página de inicio o responder una encuesta pública. El acceso se realiza bajo tu propio riesgo y te comprometes a usar el sitio de forma lícita y diligente, sin realizar acciones que puedan dañarlo, sobrecargarlo o impedir su normal funcionamiento.',
                    ],
                ],
                [
                    'title' => 'Propiedad intelectual',
                    'paragraphs' => [
                        'Los contenidos del sitio (textos, código fuente, diseño, interfaz, marca y elementos gráficos) pertenecen a David Agudelo Valencia o se utilizan con autorización, y están protegidos por la legislación de propiedad intelectual aplicable. Queda prohibida su reproducción, distribución, comunicación pública o transformación sin autorización previa y escrita, salvo los usos permitidos por la ley.',
                        'Las encuestas y respuestas creadas por usuarios pertenecen a sus respectivos titulares y no son propiedad de SystemForms, que solo las aloja y procesa para prestar el servicio.',
                    ],
                ],
                [
                    'title' => 'Responsabilidad sobre contenidos y enlaces',
                    'paragraphs' => [
                        'El creador de cada encuesta es responsable de su contenido y del tratamiento de datos que realice. SystemForms no avala necesariamente las opiniones o datos recogidos en encuestas de terceros y no responde por daños derivados de la confianza depositada en ellos.',
                        'El sitio puede incluir enlaces a páginas externas, como LinkedIn. No nos hacemos responsables del contenido, seguridad o políticas de sitios de terceros.',
                    ],
                ],
                [
                    'title' => 'Protección de datos personales',
                    'paragraphs' => [
                        'El tratamiento de datos personales se rige por la Política de Privacidad y la Política de Cookies. Para cualquier asunto relacionado escribe a david.agudelo.valencia@gmail.com.',
                    ],
                ],
                [
                    'title' => 'Legislación aplicable',
                    'paragraphs' => [
                        'Este sitio se rige por las leyes de la República de Colombia. Cualquier controversia se someterá a los jueces competentes de Colombia, sin perjuicio de los derechos que la ley reconozca a los consumidores.',
                    ],
                ],
            ],
        ],
    ],
];
