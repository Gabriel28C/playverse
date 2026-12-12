@extends('layouts.guest', ['title' => 'Normas de convivencia'])

@section('content')
    <section class="py-4 py-lg-5">
        <div class="container">
            <div class="pv-legal">
                <div class="pv-page-kicker"><i class="bi bi-shield-check"></i> Convivencia</div>
                <h1>Normas de convivencia</h1>
                <p class="fs-8 text-muted">Última actualización: 11 de diciembre de 2026</p>

                <p>
                    PlayVerse existe para que jugar acompañado sea una buena experiencia. Estas normas no son un adorno:
                    son el acuerdo que hace posible que miles de personas compartan un espacio. Al registrarte aceptas
                    cumplirlas junto con los <a href="{{ route('legal.terms') }}" class="text-lime">términos y condiciones</a>.
                </p>

                <div class="pv-rules-box my-4">
                    <h2 class="mt-0">La regla de oro</h2>
                    <p class="mb-0">
                        <strong>Trata a los demás como te gustaría que te trataran.</strong> Detrás de cada avatar hay una
                        persona que viene a jugar, aprender y desconectar. No hay sitio para el odio.
                    </p>
                </div>

                <h2>1. Cero tolerancia al odio</h2>
                <p>
                    Están prohibidos los mensajes y conductas que promuevan odio, discriminación o violencia por motivos de
                    raza, etnia, nacionalidad, género, identidad de género, orientación sexual, religión, edad, discapacidad
                    o cualquier otra condición personal. Esto incluye apodos, chistes, símbolos, imágenes y referencias
                    veladas.
                </p>

                <h2>2. No al acoso</h2>
                <ul>
                    <li>No intimides, amenaces ni persigas a otras personas, dentro o fuera de la plataforma.</li>
                    <li>No insistas después de que alguien te pida que dejes de contactarle.</li>
                    <li>No compartas información personal de otra persona sin su consentimiento.</li>
                    <li>No organices campañas contra un usuario en comunidades, mensajes o llamadas.</li>
                </ul>

                <h2>3. Respeta las conversaciones</h2>
                <p>
                    Debate ideas, no ataques personas. Puedes discrepar sobre una estrategia, un juego o una decisión de
                    moderación sin insultar. Evita el spam, las mayúsculas sostenidas y los enlaces engañosos.
                </p>

                <h2>4. Contenido apropiado</h2>
                <p>
                    No publiques contenido sexual explícito, violento o ilegal. No compartas enlaces a material pirata,
                    malware o estafas. No suplantes la identidad de otra persona ni publiques contenido que infrinja
                    derechos de autor.
                </p>

                <h2>5. Comunidades y partidas</h2>
                <ul>
                    <li>Respeta las normas internas de cada comunidad, siempre que no contradigan estas reglas generales.</li>
                    <li>Si te unes a una partida, avisa con tiempo si no podrás asistir.</li>
                    <li>No ocupes cupos de forma abusiva ni te unas para sabotear la sesión.</li>
                    <li>Usa la sala de voz para coordinar el juego y mantener un trato respetuoso.</li>
                </ul>

                <h2>6. Llamadas y voz</h2>
                <p>
                    No grabes ni transmitas una llamada sin el consentimiento explícito de todas las personas participantes.
                    No uses las llamadas para acosar, gritar, reproducir contenido ofensivo o interrumpir deliberadamente.
                    Puedes abandonar cualquier llamada en cualquier momento.
                </p>

                <h2>7. Denuncias</h2>
                <p>
                    Si presencias una conducta que rompe estas normas, usa el botón de denuncia del contenido o del perfil.
                    No respondas a la provocación ni inicies una discusión pública. Las denuncias falsas o repetitivas
                    también pueden ser sancionadas.
                </p>

                <h2>8. Consecuencias</h2>
                <p>
                    Según la gravedad y la reincidencia, la moderación puede:
                </p>
                <ul>
                    <li>Retirar el contenido infractor.</li>
                    <li>Enviar una advertencia formal.</li>
                    <li>Limitar temporalmente mensajes, publicaciones o llamadas.</li>
                    <li>Suspender o eliminar la cuenta.</li>
                </ul>
                <p>
                    Las infracciones graves, como amenazas o contenido ilegal, pueden suponer la expulsión inmediata.
                    También podemos colaborar con las autoridades cuando sea legalmente necesario.
                </p>

                <h2>9. Un entorno que construimos entre todos</h2>
                <p>
                    La moderación no puede estar en cada conversación. Tu responsabilidad también cuenta: sé la persona
                    con la que te gustaría jugar. Si algo no está claro, pregunta antes de asumir lo peor.
                </p>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="{{ route('register') }}" class="btn btn-primary">Acepto las normas, quiero unirme</a>
                    <a href="{{ route('legal.terms') }}" class="btn btn-soft">Leer los términos</a>
                </div>
            </div>
        </div>
    </section>
@endsection
