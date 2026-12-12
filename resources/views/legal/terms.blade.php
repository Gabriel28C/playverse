@extends('layouts.guest', ['title' => 'Términos y condiciones'])

@section('content')
    <section class="py-4 py-lg-5">
        <div class="container">
            <div class="pv-legal">
                <div class="pv-page-kicker"><i class="bi bi-file-earmark-text"></i> Legal</div>
                <h1>Términos y condiciones</h1>
                <p class="fs-8 text-muted">Última actualización: 11 de diciembre de 2026 · Versión {{ config('playverse.terms_version') }}</p>

                <p>
                    Bienvenido a <strong>PlayVerse</strong>, una plataforma social para jugadores. Antes de crear tu cuenta,
                    es importante que leas y aceptes estas condiciones. Al registrarte confirmas que las entiendes y que
                    te comprometes a cumplirlas junto con las <a href="{{ route('legal.guidelines') }}" class="text-lime">normas de convivencia</a>.
                </p>

                <h2>1. Quiénes somos y qué ofrecemos</h2>
                <p>
                    PlayVerse es un espacio para descubrir juegos, crear y unirse a comunidades, participar en foros,
                    coordinar partidas cooperativas, conversar por mensajes directos y realizar llamadas de voz o video
                    entre amigos. La plataforma es un punto de encuentro: no somos desarrolladores ni distribuidores de
                    los videojuegos mencionados.
                </p>

                <h2>2. Requisitos para usar la plataforma</h2>
                <ul>
                    <li>Debes tener la edad mínima legal para consentir el tratamiento de tus datos en tu país o contar con autorización de tu tutor legal.</li>
                    <li>Debes proporcionar información veraz y mantener la seguridad de tu contraseña.</li>
                    <li>No puedes utilizar PlayVerse si fuiste expulsado previamente por incumplir estas condiciones.</li>
                </ul>

                <h2>3. Tu cuenta</h2>
                <p>
                    Eres responsable de toda la actividad realizada desde tu cuenta. No compartas tus credenciales.
                    Si detectas un acceso no autorizado, cambia tu contraseña y contáctanos. Podemos suspender cuentas
                    que hayan sido comprometidas o que se usen para actividades fraudulentas.
                </p>

                <h2>4. Contenido generado por la comunidad</h2>
                <p>
                    Al publicar temas, respuestas, mensajes, descripciones de comunidades o cualquier otro contenido,
                    conservas tus derechos sobre él, pero nos concedes una licencia no exclusiva para alojarlo, mostrarlo
                    y moderarlo dentro de PlayVerse. Eres responsable de que el contenido no infrinja derechos de autor,
                    privacidad o cualquier ley aplicable.
                </p>
                <p>
                    Está prohibido publicar <strong>mensajes de odio, acoso, amenazas, discriminación, contenido sexual
                    de menores, spam o material ilegal</strong>. La moderación puede eliminar contenido y suspender cuentas
                    sin previo aviso cuando exista un riesgo para la comunidad.
                </p>

                <h2>5. Comunidades creadas por jugadores</h2>
                <p>
                    Cualquier usuario puede crear una comunidad y establecer normas internas adicionales, siempre que no
                    contradigan estas condiciones ni las normas de convivencia. Quienes administran una comunidad son
                    responsables de su moderación cotidiana, pero PlayVerse puede intervenir ante denuncias graves.
                </p>

                <h2>6. Llamadas y salas de voz</h2>
                <p>
                    Las llamadas directas y las salas de voz de partidas se prestan mediante Jitsi Meet. No grabamos las
                    llamadas. No está permitido grabar o difundir una conversación sin el consentimiento de todas las
                    personas participantes. El enlace de una sala es privado: compártelo solo con quienes deban entrar.
                </p>

                <h2>7. Privacidad y datos personales</h2>
                <p>
                    Tratamos los datos necesarios para operar la plataforma: nombre, nombre de usuario, correo electrónico,
                    actividad social y preferencias. Tu perfil público es visible para otros usuarios registrados.
                    No vendemos tus datos personales. Puedes solicitar la corrección o eliminación de tu información
                    escribiendo al equipo de soporte.
                </p>

                <h2>8. Moderación y denuncias</h2>
                <p>
                    Cualquier persona puede denunciar contenido o perfiles desde la propia plataforma. Las denuncias son
                    revisadas por el equipo de administración. Las decisiones de moderación pueden incluir la retirada de
                    contenido, la limitación de funciones o la expulsión definitiva. Puedes solicitar una revisión de la
                    decisión respondiendo a la notificación correspondiente.
                </p>

                <h2>9. Propiedad intelectual</h2>
                <p>
                    El nombre PlayVerse, su identidad visual y su código son propiedad de sus creadores. Los nombres,
                    logotipos e imágenes de los videojuegos pertenecen a sus respectivos titulares. Su aparición en la
                    plataforma tiene finalidad informativa y comunitaria.
                </p>

                <h2>10. Limitación de responsabilidad</h2>
                <p>
                    PlayVerse se ofrece “tal cual”. No garantizamos disponibilidad ininterrumpida ni la exactitud de la
                    información publicada por la comunidad. No somos responsables de los acuerdos, partidas o relaciones
                    que se originen entre usuarios, aunque trabajamos para mantener un entorno seguro.
                </p>

                <h2>11. Cambios en las condiciones</h2>
                <p>
                    Podemos actualizar estas condiciones para reflejar cambios legales o funcionales. Si los cambios son
                    sustanciales, te avisaremos dentro de la plataforma y podríamos solicitar una nueva aceptación.
                    El uso continuado después de una actualización implica su aceptación.
                </p>

                <h2>12. Contacto</h2>
                <p>
                    Para dudas sobre estas condiciones, problemas de seguridad o solicitudes de eliminación de datos,
                    escribe al equipo de administración desde tu cuenta. Responderemos lo antes posible.
                </p>

                <div class="pv-rules-box mt-4">
                    <p class="mb-0">
                        Al crear tu cuenta declaras haber leído estos términos y aceptar las
                        <a href="{{ route('legal.guidelines') }}" class="text-lime">normas de convivencia</a> de PlayVerse.
                    </p>
                </div>

                <div class="d-flex flex-wrap gap-2 mt-4">
                    <a href="{{ route('register') }}" class="btn btn-primary">Crear mi cuenta</a>
                    <a href="{{ route('legal.guidelines') }}" class="btn btn-soft">Leer las normas</a>
                </div>
            </div>
        </div>
    </section>
@endsection
