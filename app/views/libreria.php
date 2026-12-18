<?php
ux_header(
    'Librería: lecturas para cuidar y comprender — Ukux Ulew',
    'Selección editorial de libros sobre Ayurveda, herbolaria, saberes tradicionales, salud integral y relación con la Tierra. Reseñas y referencias bibliográficas.',
    'libreria'
);

$books = [
    [
        'title' => 'Ayurveda: cómo prevenir y curar las enfermedades según su constitución',
        'author' => 'Robert E. Svoboda',
        'year' => '1995',
        'publisher' => 'Editorial Kairós',
        'isbn' => '9788472453296',
        'category' => 'Ayurveda',
        'category_key' => 'ayurveda',
        'bio' => 'Robert E. Svoboda es médico ayurvédico formado en el Tilak Ayurveda Mahavidyalaya, en Pune, India, y discípulo de Vasant Lad. Su trabajo ha contribuido a divulgar el Ayurveda en distintos contextos culturales.',
        'review' => 'Una introducción amplia a la mirada ayurvédica de la constitución individual. Explica Prakriti y los tres Doshas —Vata, Pitta y Kapha— y relaciona sus cualidades con la alimentación, el descanso, la actividad y los ritmos de vida. Su valor está en presentar un sistema tradicional como una forma integral de observar la vida cotidiana.',
        'analysis' => 'Es una lectura de fundamentos: ayuda a comprender por qué el Ayurveda no propone una única rutina válida para todas las personas. Conviene leer sus categorías como conceptos propios de una tradición médica y cultural, no como diagnósticos biomédicos ni etiquetas fijas.',
        'why' => 'Se recomienda como puerta de entrada al vocabulario ayurvédico que aparece en las guías de Ukux Ulew, especialmente Prakriti, Dosha y equilibrio cotidiano. Permite contextualizar las prácticas antes de llevarlas a la vida diaria.',
        'reference' => 'Svoboda, R. E. (1995). Ayurveda: cómo prevenir y curar las enfermedades según su constitución. Editorial Kairós.',
        'url' => 'https://www.editorialkairos.com/catalogo/p/ayurveda',
    ],
    [
        'title' => 'Ayurveda para las mujeres: una guía para la vitalidad y la salud',
        'author' => 'Robert E. Svoboda',
        'year' => '2006',
        'publisher' => 'Editorial Kairós',
        'isbn' => '9788472456259',
        'category' => 'Ayurveda y salud de las mujeres',
        'category_key' => 'ayurveda',
        'bio' => 'Robert E. Svoboda es médico ayurvédico y autor de obras de divulgación sobre esta tradición. Se formó en India y ha impartido cursos y conferencias sobre Ayurveda.',
        'review' => 'El libro aborda la salud de las mujeres desde el marco ayurvédico y recorre dimensiones físicas, mentales, emocionales y espirituales. Presenta orientaciones de cuidado a lo largo de distintas etapas de la vida y explica cómo esta tradición entiende la relación entre constitución, hábitos y entorno.',
        'analysis' => 'Su interés editorial reside en que coloca la experiencia femenina en el centro de la conversación sobre salud. Al mismo tiempo, es una obra publicada hace dos décadas: algunas explicaciones y recomendaciones deben situarse en su contexto histórico y contrastarse con información clínica actual.',
        'why' => 'Se recomienda para ampliar la conversación sobre bienestar de las mujeres sin reducirla a una lista de síntomas. Puede leerse críticamente junto con fuentes contemporáneas de salud, reconociendo tanto su perspectiva cultural como sus límites.',
        'reference' => 'Svoboda, R. E. (2006). Ayurveda para las mujeres: una guía para la vitalidad y la salud. Editorial Kairós.',
        'url' => 'https://www.editorialkairos.com/catalogo/p/ayurveda-para-las-mujeres',
    ],
    [
        'title' => 'Curación Ayurveda: guía completa para el tratamiento en el hogar',
        'author' => 'Vasant Lad',
        'year' => '2014',
        'publisher' => 'Gaia Ediciones',
        'isbn' => '9788484454823',
        'category' => 'Ayurveda práctico',
        'category_key' => 'ayurveda',
        'bio' => 'Vasant Lad es médico ayurvédico, educador y fundador del Ayurvedic Institute. Su labor docente ha sido central en la difusión internacional del Ayurveda.',
        'review' => 'Un manual de consulta que organiza principios ayurvédicos y prácticas domésticas alrededor de la alimentación, las rutinas, las plantas y el cuidado cotidiano. Su formato está pensado para volver a capítulos concretos según el tema que se desea comprender.',
        'analysis' => 'La obra traduce un sistema complejo a un lenguaje práctico, pero esa misma orientación puede hacer que algunas indicaciones parezcan recetas universales. Las prácticas tradicionales descritas no deben sustituir tratamientos, ni combinarse con medicamentos o suplementos sin orientación profesional.',
        'why' => 'Se recomienda como referencia para conocer la amplitud de la tradición ayurvédica y contrastar sus propuestas con el enfoque prudente del prontuario: contexto, individualidad y precauciones antes que promesas.',
        'reference' => 'Lad, V. (2014). Curación Ayurveda: guía completa para el tratamiento en el hogar. Gaia Ediciones.',
        'url' => 'https://latam.casadellibro.com/libro-curacion-ayurveda-guia-completa-para-el-tratamiento-en-el-hogar/9788484454823/2269095',
    ],
    [
        'title' => 'Herbolaria: una aliada para tu sanación',
        'author' => 'Marián de Llaca',
        'year' => '2024',
        'publisher' => 'Grijalbo',
        'isbn' => '9786073840774',
        'category' => 'Herbolaria',
        'category_key' => 'herbolaria',
        'bio' => 'Marián de Llaca es terapeuta en medicina alternativa y cuenta con formación en antropología social. Su trayectoria reúne trabajo de campo, aprendizaje con practicantes tradicionales y exploración de distintas corrientes de cuidado holístico.',
        'review' => 'Este compendio reúne información sobre plantas, raíces, frutos, alimentos e infusiones y propone acercarse a la herbolaria como un saber práctico transmitido entre generaciones. La edición revisada organiza contenidos por sistemas del cuerpo y combina explicaciones con ejemplos de uso tradicional.',
        'analysis' => 'Su principal aporte para el lector general es la amplitud y accesibilidad. No obstante, el lenguaje de sanación holística no equivale a evidencia de eficacia clínica: cada planta requiere identificación correcta, dosis, evaluación de interacciones y revisión de contraindicaciones.',
        'why' => 'Se recomienda como panorama inicial de la herbolaria y como invitación a reconocer el conocimiento botánico. Para decisiones de salud, es importante complementar la lectura con fuentes farmacológicas y profesionales cualificados.',
        'reference' => 'De Llaca, M. (2024). Herbolaria: una aliada para tu sanación. Grijalbo.',
        'url' => 'https://www.penguinlibros.com/mx/tematicas/341052-libro-herbolaria-9786073840774',
    ],
    [
        'title' => 'Herbolaria Maya: medicina tradicional. Plantas, sus usos y costumbres',
        'author' => 'Román Pat Caamal',
        'year' => '2021',
        'publisher' => 'Edición del autor',
        'isbn' => '9786079945701',
        'category' => 'Saberes mayas y herbolaria',
        'category_key' => 'territorio',
        'bio' => 'Román Pat Caamal es autor de esta obra de divulgación dedicada a la medicina tradicional maya y a la transmisión de conocimientos sobre plantas y prácticas de cuidado.',
        'review' => 'El libro reúne usos y costumbres vinculados con hierbas, hojas, raíces, tallos, frutos y cortezas. Su propuesta se orienta a documentar saberes transmitidos entre generaciones y a mantener accesible una parte del patrimonio medicinal maya.',
        'analysis' => 'Su relevancia no está únicamente en enumerar plantas, sino en recordar que los conocimientos herbolarios tienen historia, territorio y comunidad. Una lectura respetuosa evita separar las prácticas de las personas y contextos que las sostienen, y no convierte la tradición en una garantía automática de seguridad.',
        'why' => 'Se recomienda porque conecta directamente con la raíz mesoamericana y el interés de Ukux Ulew por los saberes vivos. Es una invitación a reconocer la diversidad de tradiciones y a acercarse a ellas sin apropiación ni simplificación.',
        'reference' => 'Pat Caamal, R. (2021). Herbolaria Maya: medicina tradicional. Plantas, sus usos y costumbres. Román Pat Caamal.',
        'url' => 'https://isbnmexico.indautor.cerlalc.org/catalogo.php?mode=detalle&nt=343319',
    ],
    [
        'title' => 'Explorando la herbolaria chiapaneca: remedios más comunes con validación científica',
        'author' => 'José Carlos Ovando Zambrano, Esther Candelaria Martínez Molina y Julia Manuela Lázaro Zermeño',
        'year' => '2024',
        'publisher' => 'UNACH / ANUIES',
        'isbn' => '9786074512403',
        'category' => 'Herbolaria y evidencia',
        'category_key' => 'herbolaria',
        'bio' => 'José Carlos Ovando Zambrano, Esther Candelaria Martínez Molina y Julia Manuela Lázaro Zermeño son autores vinculados a la investigación y divulgación académica de la herbolaria chiapaneca.',
        'review' => 'La publicación explora plantas medicinales de Chiapas y remedios de uso común, relacionando el conocimiento tradicional con investigaciones científicas sobre sus posibles propiedades. Presenta ejemplos de especies locales y explica la importancia de identificar las plantas y estudiar sus efectos.',
        'analysis' => 'Es una de las propuestas más cercanas al criterio editorial de tender puentes entre tradición y ciencia. La validación de una propiedad en laboratorio no demuestra por sí sola que un remedio sea eficaz o seguro en personas; el libro resulta valioso también por abrir esa distinción.',
        'why' => 'Se recomienda como lectura de referencia para aproximarse a la herbolaria con curiosidad y pensamiento crítico, sin descalificar los saberes comunitarios ni confundir uso tradicional con eficacia clínica comprobada.',
        'reference' => 'Ovando Zambrano, J. C., Martínez Molina, E. C., & Lázaro Zermeño, J. M. (2024). Explorando la herbolaria chiapaneca: remedios más comunes con validación científica. UNACH / ANUIES.',
        'url' => 'https://www.dgip.unach.mx/publicaciones-cientificas/images/documentos/16_Explorando_la_herbolaria_chiapaneca.pdf',
    ],
    [
        'title' => 'Saberes en diálogo: recetas de la flora medicinal de Yucatán y Quintana Roo',
        'author' => 'Ángeles Sánchez Contreras, Guadalupe López Puc, Alberto Uc Várguez y Gilbert José Herrera Cool (coords.)',
        'year' => '2025',
        'publisher' => 'CIATEJ',
        'isbn' => '9786078734924',
        'category' => 'Saberes comunitarios',
        'category_key' => 'territorio',
        'bio' => 'La obra es resultado de una colaboración entre personas investigadoras, sabedores tradicionales y participantes del Jardín Etnobiológico de Quintana Roo. Sus coordinadores articulan conocimientos de etnobiología, flora medicinal y trabajo comunitario.',
        'review' => 'Este libro documenta preparaciones tradicionales de la flora medicinal de Yucatán y Quintana Roo: ungüentos, pomadas, bálsamos, infusiones, cocimientos, cataplasmas y alimentos. Incluye contexto cultural, advertencias y referencias al trabajo de campo que permitió reunir las recetas.',
        'analysis' => 'Su fortaleza está en el diálogo horizontal entre conocimiento comunitario y ciencia, así como en situar las preparaciones en territorios concretos. No presenta la herbolaria como un recetario universal: reconoce a quienes conservan y transmiten los saberes y la necesidad de cuidar la biodiversidad.',
        'why' => 'Se recomienda especialmente porque encarna una ética de colaboración y reconocimiento de los saberes locales afín a Ukux Ulew. Además, es una publicación reciente y ofrece un ejemplo concreto de documentación responsable.',
        'reference' => 'Sánchez Contreras, Á., López Puc, G., Uc Várguez, A., & Herrera Cool, G. J. (Coords.). (2025). Saberes en diálogo: recetas de la flora medicinal de Yucatán y Quintana Roo. CIATEJ.',
        'url' => 'https://libros.ciatej.mx/index.php/libros_ciatej/catalog/book/19',
    ],
    [
        'title' => 'Una trenza de hierba sagrada: saber indígena, conocimiento científico y las enseñanzas de las plantas',
        'author' => 'Robin Wall Kimmerer',
        'year' => '2021 (edición en español)',
        'publisher' => 'Capitán Swing',
        'isbn' => '9788412281743',
        'category' => 'Ecología y saberes indígenas',
        'category_key' => 'territorio',
        'bio' => 'Robin Wall Kimmerer es botánica, escritora y profesora; pertenece a la Citizen Potawatomi Nation y fundó el Center for Native Peoples and the Environment. Su trabajo explora los encuentros entre conocimiento botánico, saber indígena y reciprocidad ecológica.',
        'review' => 'A través de relatos, memoria personal y reflexión científica, Kimmerer propone aprender de las plantas y reconocer que la relación humana con el mundo vivo implica reciprocidad. La obra entrelaza observación botánica, historias indígenas y preguntas sobre gratitud, cuidado y responsabilidad.',
        'analysis' => 'El libro desplaza la mirada instrumental de la naturaleza: las plantas dejan de aparecer solo como recursos y se presentan como parte de relaciones de aprendizaje y obligación mutua. Su escritura también permite pensar cómo dialogan formas distintas de producir conocimiento sin reducir una a la otra.',
        'why' => 'Se recomienda como una lectura central para la dimensión ética y ecológica de Ukux Ulew. Amplía la idea de bienestar más allá del individuo y ayuda a pensar el cuidado como relación con otros seres y con el territorio.',
        'reference' => 'Kimmerer, R. W. (2021). Una trenza de hierba sagrada: saber indígena, conocimiento científico y las enseñanzas de las plantas. Capitán Swing.',
        'url' => 'https://capitanswing.com/catalogo/una-trenza-de-hierba-sagrada/',
    ],
    [
        'title' => 'Ecosofía: la sabiduría de la Tierra',
        'author' => 'Raimon Panikkar; edición e introducción de Jordi Pigem',
        'year' => '2021',
        'publisher' => 'Fragmenta Editorial',
        'isbn' => '9788417796518',
        'category' => 'Filosofía y ecología',
        'category_key' => 'tierra',
        'bio' => 'Raimon Panikkar (1918–2010) fue filósofo y teólogo, reconocido por su pensamiento intercultural e interreligioso. Jordi Pigem, filósofo y ensayista, prepara la edición e introduce esta selección dedicada a la ecosofía.',
        'review' => 'Este ensayo plantea que la Tierra no puede entenderse solo como objeto de estudio o fuente de materias primas. La ecosofía invita a unir conocimiento ecológico y sabiduría, y a revisar la manera en que la humanidad habita la biosfera.',
        'analysis' => 'Su aporte es filosófico: cuestiona la separación tajante entre humanidad y naturaleza y propone una conciencia ecológica con dimensión intercultural. No es un manual de salud ni una guía de prácticas, sino un marco para pensar los fundamentos éticos del cuidado.',
        'why' => 'Se recomienda para profundizar en la raíz de la expresión Corazón de la Tierra. Ofrece lenguaje y argumentos para comprender el bienestar como una relación situada con el planeta, no como un consumo individual de soluciones.',
        'reference' => 'Panikkar, R. (2021). Ecosofía: la sabiduría de la Tierra (J. Pigem, Ed. e introd.). Fragmenta Editorial.',
        'url' => 'https://www.fragmenta.cat/es/producte/ecosofia-2/',
    ],
    [
        'title' => 'Aliviar los males de los cuerpos y de los espíritus: medicina herborista y chamanismo entre los maseualmej',
        'author' => 'Pierre Beaucage, Grupo Youalxochit y Taller de Tradición Oral del CEPEC',
        'year' => '2026',
        'publisher' => 'Universidad de las Américas Puebla',
        'isbn' => '9789709648614',
        'category' => 'Antropología y medicina tradicional',
        'category_key' => 'territorio',
        'bio' => 'Pierre Beaucage es antropólogo y profesor emérito de la Universidad de Montreal. La obra es fruto de un intercambio de largo aliento con el Grupo Youalxochit y el Taller de Tradición Oral del CEPEC, colectivos de la comunidad maseual de San Miguel Tzinacapan, Puebla.',
        'review' => 'El libro presenta conocimientos y prácticas maseualmej sobre salud y curación: representaciones del cuerpo, plantas medicinales, enfermedades, cosmología y prácticas rituales. Su proceso de investigación se construyó mediante colaboración, entrevistas en lengua maseual y español, traducción y revisión colectiva.',
        'analysis' => 'La contribución más importante es metodológica y política: la producción de conocimiento no se organiza como extracción de información de una comunidad, sino como intercambio sostenido y trabajo compartido. Además, muestra que las concepciones del cuerpo y la salud están enlazadas con dimensiones comunitarias y territoriales.',
        'why' => 'Se recomienda para acercarse con profundidad a la pluralidad de sistemas de salud y a la importancia de reconocer la autoría y agencia de las comunidades. Es una lectura especialmente pertinente para una librería que no quiere folklorizar los saberes ancestrales.',
        'reference' => 'Beaucage, P., Grupo Youalxochit, & Taller de Tradición Oral del CEPEC. (2026). Aliviar los males de los cuerpos y de los espíritus: medicina herborista y chamanismo entre los maseualmej. Universidad de las Américas Puebla.',
        'url' => 'https://catalogoeditorial.udlap.mx/producto/aliviar-los-males-de-los-cuerpos-y-de-los-espiritus/',
    ],
    [
        'title' => 'Plantas medicinales: la realidad de una tradición ancestral',
        'author' => 'Salvador Horacio Guzmán Maldonado, Rocío Serafina Díaz Huacuz y Mario Martín González Chavira',
        'year' => '2017',
        'publisher' => 'INIFAP',
        'isbn' => '9786073708562',
        'category' => 'Botánica y conocimiento científico',
        'category_key' => 'herbolaria',
        'bio' => 'Salvador Horacio Guzmán Maldonado, Rocío Serafina Díaz Huacuz y Mario Martín González Chavira son autores vinculados a la investigación agropecuaria y al estudio de plantas de interés medicinal en México.',
        'review' => 'La publicación revisa el lugar de las plantas medicinales en una tradición de larga duración y aborda su estudio desde la investigación científica. Es una referencia institucional útil para acercarse a la documentación botánica y a la discusión sobre los usos medicinales de las plantas.',
        'analysis' => 'Su valor es complementar los testimonios y repertorios tradicionales con una perspectiva de investigación. Permite formular preguntas sobre identificación de especies, composición, evaluación de propiedades y conservación, evitando asumir que toda planta de uso histórico tiene eficacia o seguridad demostradas.',
        'why' => 'Se recomienda como contrapeso documental para quienes desean explorar la herbolaria con rigor. Ayuda a construir el puente tradición-ciencia que orienta el prontuario y a distinguir niveles de evidencia.',
        'reference' => 'Guzmán Maldonado, S. H., Díaz Huacuz, R. S., & González Chavira, M. M. (2017). Plantas medicinales: la realidad de una tradición ancestral. INIFAP.',
        'url' => 'https://isbnmexico.indautor.cerlalc.org/catalogo.php?mode=detalle&nt=247431',
    ],
];

$categories = ['todos' => 'Todas las lecturas', 'ayurveda' => 'Ayurveda', 'herbolaria' => 'Herbolaria', 'territorio' => 'Saberes y territorio', 'tierra' => 'Filosofía y Tierra'];
?>

<style>
.libreria-intro{max-width:790px;margin:0 auto 2.5rem;text-align:center}
.libreria-toolbar{display:flex;flex-wrap:wrap;gap:.75rem;align-items:center;justify-content:space-between;margin:2rem 0 1.5rem}
.libreria-search{flex:1 1 260px;max-width:390px;padding:.85rem 1rem;border:1px solid var(--border-color,#d8d2c8);border-radius:999px;background:var(--surface,#fff);color:var(--text,#333);font:inherit}
.libreria-filters{display:flex;flex-wrap:wrap;gap:.45rem}
.libreria-filter{border:1px solid var(--border-color,#d8d2c8);border-radius:999px;padding:.55rem .85rem;background:transparent;color:inherit;font:inherit;font-size:.82rem;cursor:pointer}
.libreria-filter[aria-pressed=true]{background:var(--color-primary,#526b55);border-color:var(--color-primary,#526b55);color:#fff}
.libreria-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:1.2rem}
.libreria-card{display:grid;grid-template-columns:150px minmax(0,1fr);gap:1.15rem;padding:1.15rem;align-items:start}
.libreria-cover-wrap{position:relative;min-height:220px;display:flex;align-items:center;justify-content:center;background:var(--surface-alt,#eee9df);border-radius:8px;overflow:hidden}
.libreria-cover{display:block;width:100%;height:220px;object-fit:contain;filter:drop-shadow(0 7px 8px rgba(0,0,0,.14))}
.libreria-cover-fallback{display:flex;flex-direction:column;justify-content:space-between;width:82%;height:198px;padding:1rem .8rem;background:linear-gradient(155deg,#d8c9a8,#78846c);color:#fff;text-align:center;box-shadow:0 8px 16px rgba(0,0,0,.18);font-family:Georgia,serif}
.libreria-cover-fallback strong{font-size:1.05rem;line-height:1.15}
.libreria-cover-fallback small{font: .65rem Arial,sans-serif;letter-spacing:.08em;text-transform:uppercase}
.libreria-card h2{font-size:1.32rem;line-height:1.15;margin:.4rem 0 .45rem}
.libreria-meta{font-size:.78rem;color:var(--text-muted,#777);line-height:1.55}
.libreria-card p{font-size:.91rem;line-height:1.65;margin:.65rem 0}
.libreria-card h3{font-size:.91rem;margin:1rem 0 .2rem;color:var(--color-primary,#526b55)}
.libreria-category{display:inline-block;font-size:.7rem;letter-spacing:.08em;text-transform:uppercase;color:var(--color-primary,#526b55)}
.libreria-reference{padding-top:.7rem;border-top:1px solid var(--border-color,#ddd);font-size:.78rem;line-height:1.55}
.libreria-reference a{display:inline-block;margin-top:.35rem}
.libreria-empty{grid-column:1/-1;text-align:center;padding:2rem}
.libreria-note{max-width:900px;margin:2rem auto 0}
@media(max-width:900px){.libreria-grid{grid-template-columns:1fr}}
@media(max-width:560px){.libreria-card{grid-template-columns:105px minmax(0,1fr);gap:.8rem;padding:.85rem}.libreria-cover-wrap{min-height:165px}.libreria-cover{height:165px}.libreria-cover-fallback{height:150px;padding:.65rem .5rem}.libreria-cover-fallback strong{font-size:.83rem}.libreria-card h2{font-size:1.08rem}.libreria-card p{font-size:.86rem}}
</style>

<section class="hero section-main">
  <div class="container">
    <?php ux_breadcrumbs([['label' => 'Inicio', 'url' => '/'], ['label' => 'Librería']]); ?>
    <div class="libreria-intro">
      <span class="eyebrow">Biblioteca viva · Ukux Ulew</span>
      <h1 class="display-title">Leer también es una forma de <em>cuidar</em></h1>
      <p class="lead">Una selección de libros para explorar la salud integral, la sabiduría ayurvédica, la herbolaria y las relaciones entre los seres humanos y la Tierra. No es una lista de recetas infalibles: es una invitación a leer, contrastar y aprender con respeto.</p>
      <p>Esta librería reúne perspectivas distintas —tradiciones médicas, investigación botánica, diálogo comunitario y pensamiento ecológico— que conversan con los pilares editoriales de Ukux Ulew.</p>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container">
    <div class="section-header">
      <span class="eyebrow">Selección editorial</span>
      <h2 class="section-title">Lecturas para <em>profundizar</em></h2>
      <p class="lead">Cada ficha incluye una reseña, una lectura crítica, una semblanza de autoría y el motivo de su recomendación.</p>
    </div>

    <div class="libreria-toolbar" aria-label="Herramientas para explorar la librería">
      <input id="libreria-search" class="libreria-search" type="search" placeholder="Buscar título, autora, autor o tema…" aria-label="Buscar libros">
      <div class="libreria-filters" role="group" aria-label="Filtrar por tema">
        <?php foreach ($categories as $key => $label): ?>
          <button class="libreria-filter" type="button" data-filter="<?= htmlspecialchars($key) ?>" aria-pressed="<?= $key === 'todos' ? 'true' : 'false' ?>"><?= htmlspecialchars($label) ?></button>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="libreria-grid" id="libreria-grid">
      <?php foreach ($books as $index => $book): ?>
        <article class="card libreria-card" data-category="<?= htmlspecialchars($book['category_key']) ?>" data-search="<?= htmlspecialchars(mb_strtolower($book['title'] . ' ' . $book['author'] . ' ' . $book['category'])) ?>">
          <div class="libreria-cover-wrap">
            <img
              class="libreria-cover"
              src="https://covers.openlibrary.org/b/isbn/<?= htmlspecialchars($book['isbn']) ?>-L.jpg?default=false"
              alt="Portada de <?= htmlspecialchars($book['title']) ?>"
              loading="lazy"
              onerror="this.style.display='none';this.nextElementSibling.hidden=false"
            >
            <div class="libreria-cover-fallback" hidden aria-hidden="true">
              <small>Ukux Ulew · Lectura recomendada</small>
              <strong><?= htmlspecialchars($book['title']) ?></strong>
              <small><?= htmlspecialchars($book['author']) ?></small>
            </div>
          </div>
          <div>
            <span class="libreria-category"><?= htmlspecialchars($book['category']) ?></span>
            <h2><?= ($index + 1) ?>. <?= htmlspecialchars($book['title']) ?></h2>
            <div class="libreria-meta"><?= htmlspecialchars($book['author']) ?><br><?= htmlspecialchars($book['publisher']) ?> · <?= htmlspecialchars($book['year']) ?><br>ISBN: <?= htmlspecialchars($book['isbn']) ?></div>

            <h3>Reseña</h3>
            <p><?= htmlspecialchars($book['review']) ?></p>

            <h3>Lectura y análisis</h3>
            <p><?= htmlspecialchars($book['analysis']) ?></p>

            <h3>Sobre la autoría</h3>
            <p><?= htmlspecialchars($book['bio']) ?></p>

            <h3>¿Por qué lo recomendamos?</h3>
            <p><?= htmlspecialchars($book['why']) ?></p>

            <div class="libreria-reference">
              <strong>Referencia bibliográfica</strong><br>
              <?= htmlspecialchars($book['reference']) ?><br>
              <a href="<?= htmlspecialchars($book['url']) ?>" target="_blank" rel="noopener noreferrer">Consultar ficha editorial o académica ↗</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
      <p class="libreria-empty" id="libreria-empty" hidden>No encontramos libros con esos términos. Prueba otra búsqueda o categoría.</p>
    </div>

    <div class="libreria-note">
      <?php ux_health_disclaimer('full'); ?>
      <p class="text-secondary" style="font-size:.85rem;margin-top:1rem">Criterio de selección: se priorizaron publicaciones con ficha editorial, ISBN o respaldo institucional localizable. Las obras de medicina tradicional se presentan como documentos culturales y fuentes de conocimiento, no como prescripciones. La disponibilidad de las ediciones puede variar.</p>
    </div>
  </div>
</section>

<script>
(function () {
  const search = document.getElementById('libreria-search');
  const cards = Array.from(document.querySelectorAll('.libreria-card'));
  const filters = Array.from(document.querySelectorAll('.libreria-filter'));
  const empty = document.getElementById('libreria-empty');
  let active = 'todos';
  function update() {
    const query = (search.value || '').trim().toLocaleLowerCase('es');
    let visible = 0;
    cards.forEach(card => {
      const categoryMatch = active === 'todos' || card.dataset.category === active;
      const textMatch = !query || card.dataset.search.includes(query);
      const show = categoryMatch && textMatch;
      card.hidden = !show;
      if (show) visible++;
    });
    empty.hidden = visible !== 0;
  }
  filters.forEach(button => button.addEventListener('click', () => {
    active = button.dataset.filter;
    filters.forEach(item => item.setAttribute('aria-pressed', item === button ? 'true' : 'false'));
    update();
  }));
  search.addEventListener('input', update);
})();
</script>

<?php ux_footer('libreria'); ?>
