<?php

namespace Database\Seeders;

use App\Models\Call;
use App\Models\Community;
use App\Models\CommunityMembership;
use App\Models\CoopSession;
use App\Models\CoopSessionMember;
use App\Models\DirectMessage;
use App\Models\Friendship;
use App\Models\Game;
use App\Models\Report;
use App\Models\Thread;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $admin = User::query()->create([
                'name' => 'Equipo PlayVerse',
                'username' => 'playverse_admin',
                'email' => 'admin@playverse.test',
                'password' => 'password',
                'bio' => 'Cuenta del equipo de administración. Aquí cuidamos que PlayVerse siga siendo un buen lugar para jugar.',
                'avatar_color' => '#8b5cf6',
                'is_admin' => true,
                'last_seen_at' => now(),
                'terms_accepted_at' => now(),
                'guidelines_accepted_at' => now(),
                'terms_version' => config('playverse.terms_version'),
            ]);

            $demo = User::query()->create([
                'name' => 'Demo Jugador',
                'username' => 'demo',
                'email' => 'demo@playverse.test',
                'password' => 'password',
                'bio' => 'Jugador de shooters y RPGs. Buscando squad para ranked tranquilo y campañas de rol los viernes.',
                'avatar_color' => '#b8ff3d',
                'last_seen_at' => now(),
                'terms_accepted_at' => now(),
                'guidelines_accepted_at' => now(),
                'terms_version' => config('playverse.terms_version'),
            ]);

            $players = collect([
                ['name' => 'Luna Kitsune', 'username' => 'lunakitsune', 'email' => 'luna@playverse.test', 'bio' => 'Main duelista y coleccionista de skins. Me gusta el ranked, pero más las risas en llamada.', 'avatar_color' => '#8b5cf6', 'online' => true],
                ['name' => 'Diego Razor', 'username' => 'razorcloud', 'email' => 'diego@playverse.test', 'bio' => 'Jungla de LoL, support de Valorant y el que siempre lleva los snacks. Partidas sin gritos.', 'avatar_color' => '#22d3ee', 'online' => true],
                ['name' => 'Mika Snap', 'username' => 'mika_snap', 'email' => 'mika@playverse.test', 'bio' => 'Diseñadora, fan de los cozy games y de las campañas de rol. Dados, té y paciencia.', 'avatar_color' => '#fb7185', 'online' => true],
                ['name' => 'Nox Arcane', 'username' => 'noxarcane', 'email' => 'nox@playverse.test', 'bio' => 'CS2 premier y Elden Ring. Micrófono activo, ego en pausa.', 'avatar_color' => '#f59e0b', 'online' => false],
                ['name' => 'Sergio GG', 'username' => 'sergio_gg', 'email' => 'sergio@playverse.test', 'bio' => 'Todoterreno. Si hay que cubrir un puesto, lo cubro. Fan del ARAM y de las partidas largas.', 'avatar_color' => '#34d399', 'online' => true],
                ['name' => 'Valeria Phoenix', 'username' => 'vale_phoenix', 'email' => 'vale@playverse.test', 'bio' => 'Creadora de contenido y builder de Minecraft. Proyectos grandes, gente tranquila.', 'avatar_color' => '#f472b6', 'online' => false],
                ['name' => 'Gustavo Byte', 'username' => 'tavo_byte', 'email' => 'tavo@playverse.test', 'bio' => 'Redstone, granjas y automatización. Pregúntenme por hierro, no por PvP.', 'avatar_color' => '#60a5fa', 'online' => false],
                ['name' => 'Iris Moon', 'username' => 'iris_moon', 'email' => 'iris@playverse.test', 'bio' => 'Máster de rol y jugadora de Baldur\'s Gate 3. La historia siempre se puede complicar más.', 'avatar_color' => '#c084fc', 'online' => true],
            ])->map(fn (array $data) => User::query()->create([
                'name' => $data['name'],
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => 'password',
                'bio' => $data['bio'],
                'avatar_color' => $data['avatar_color'],
                'last_seen_at' => $data['online'] ? now()->subMinutes(fake()->numberBetween(0, 4)) : now()->subHours(6),
                'terms_accepted_at' => now(),
                'guidelines_accepted_at' => now(),
                'terms_version' => config('playverse.terms_version'),
            ]));

            [$luna, $razor, $mika, $nox, $sergio, $vale, $tavo, $iris] = $players->all();

            $games = Game::query()->get()->keyBy('slug');

            $nightOwls = Community::query()->create([
                'game_id' => $games['valorant']->id,
                'owner_id' => $demo->id,
                'name' => 'NightOwls',
                'slug' => 'nightowls',
                'tagline' => 'Rankeds nocturnas sin gritos, sin egos y con ganas de mejorar.',
                'description' => 'Somos una comunidad pequeña de Valorant que juega por las noches. Buscamos gente que quiera subir de rango, aprender agentes nuevos y reírse de las derrotas. No importa si eres Iron o Radiant: aquí se viene a jugar en equipo.',
                'rules' => "Respeto siempre, dentro y fuera de la partida.\nNada de mensajes de odio, acoso o discriminación.\nAvisa si cancelas una partida.\nEl feedback se da para ayudar, no para humillar.",
                'icon' => '🦉',
                'accent_color' => '#b8ff3d',
                'visibility' => 'public',
            ]);

            $blockhaven = Community::query()->create([
                'game_id' => $games['minecraft']->id,
                'owner_id' => $luna->id,
                'name' => 'Blockhaven',
                'slug' => 'blockhaven',
                'tagline' => 'Construimos mundos enormes y amistades que duran más que un servidor.',
                'description' => 'Servidor cooperativo y comunidad de Minecraft para proyectos de construcción, granjas y exploración. Compartimos planos, organizamos noches de minería y ayudamos a quien empieza.',
                'rules' => "No destruyas construcciones ajenas.\nPide permiso antes de tocar granjas compartidas.\nComparte materiales y deja el mundo mejor de como lo encontraste.",
                'icon' => '⛏️',
                'accent_color' => '#4ade80',
                'visibility' => 'public',
            ]);

            $laGrieta = Community::query()->create([
                'game_id' => $games['league-of-legends']->id,
                'owner_id' => $razor->id,
                'name' => 'La Grieta Tranquila',
                'slug' => 'la-grieta-tranquila',
                'tagline' => 'Cola flexible, ARAM y cero paciencia para el tilt.',
                'description' => 'Un espacio para jugar League of Legends sin la energía de soloq. Organizamos flex, ARAM y partidas personalizadas. Aquí se puede perder una partida sin que nadie empiece a insultar.',
                'rules' => "Cero flame. Si te enojas, silencia el chat y respira.\nNo abandones partidas.\nLas críticas van con respeto y contexto.",
                'icon' => '⚔️',
                'accent_color' => '#818cf8',
                'visibility' => 'public',
            ]);

            $mesaDeRol = Community::query()->create([
                'game_id' => $games['baldurs-gate-3']->id,
                'owner_id' => $iris->id,
                'name' => 'La Mesa de Rol',
                'slug' => 'la-mesa-de-rol',
                'tagline' => 'Campañas cooperativas, personajes raros y decisiones cuestionables.',
                'description' => 'Comunidad dedicada a Baldur\'s Gate 3 y al rol cooperativo. Organizamos campañas semanales, one-shots y charlas sobre builds. No hace falta experiencia previa: solo ganas de contar una historia juntos.',
                'rules' => "Respeta el turno y las decisiones del grupo.\nNo hagas spoilers sin avisar.\nLa campaña es un espacio seguro: el acoso no tiene cabida.",
                'icon' => '🐉',
                'accent_color' => '#c084fc',
                'visibility' => 'public',
            ]);

            $quietCorner = Community::query()->create([
                'game_id' => $games['counter-strike-2']->id,
                'owner_id' => $nox->id,
                'name' => 'Quiet Corner',
                'slug' => 'quiet-corner',
                'tagline' => 'Solo gente tranquila con micrófono y ganas de mejorar.',
                'description' => 'Comunidad privada para jugar Premier y wingman sin toxicidad. Entrada por solicitud para mantener el ambiente. Buscamos jugadores constantes, con comunicación clara y cero ego.',
                'rules' => "Micrófono y comunicación clara.\nNada de insultos ni gritos.\nSi faltas a una partida acordada, avisa.",
                'icon' => '🎯',
                'accent_color' => '#f59e0b',
                'visibility' => 'private',
            ]);

            $memberships = [
                [$nightOwls, $luna, 'moderator'],
                [$nightOwls, $razor, 'member'],
                [$nightOwls, $mika, 'member'],
                [$nightOwls, $sergio, 'member'],
                [$nightOwls, $nox, 'member'],
                [$blockhaven, $tavo, 'moderator'],
                [$blockhaven, $vale, 'member'],
                [$blockhaven, $mika, 'member'],
                [$blockhaven, $demo, 'member'],
                [$laGrieta, $demo, 'member'],
                [$laGrieta, $sergio, 'member'],
                [$laGrieta, $nox, 'member'],
                [$laGrieta, $iris, 'member'],
                [$mesaDeRol, $mika, 'member'],
                [$mesaDeRol, $vale, 'member'],
                [$quietCorner, $sergio, 'member'],
            ];

            foreach ([[$nightOwls, $demo], [$blockhaven, $luna], [$laGrieta, $razor], [$mesaDeRol, $iris], [$quietCorner, $nox]] as [$community, $owner]) {
                CommunityMembership::query()->create([
                    'community_id' => $community->id,
                    'user_id' => $owner->id,
                    'role' => 'owner',
                    'status' => 'active',
                    'joined_at' => now()->subMonths(2),
                ]);
            }

            foreach ($memberships as [$community, $member, $role]) {
                CommunityMembership::query()->firstOrCreate(
                    ['community_id' => $community->id, 'user_id' => $member->id],
                    [
                        'role' => $role,
                        'status' => 'active',
                        'joined_at' => now()->subDays(fake()->numberBetween(3, 45)),
                    ],
                );
            }

            foreach ([[$mesaDeRol, $demo], [$quietCorner, $demo], [$quietCorner, $mika]] as [$community, $member]) {
                CommunityMembership::query()->firstOrCreate(
                    ['community_id' => $community->id, 'user_id' => $member->id],
                    [
                        'role' => 'member',
                        'status' => 'pending',
                        'joined_at' => null,
                    ],
                );
            }

            $threadSpecs = [
                [
                    'community' => $nightOwls,
                    'author' => $demo,
                    'title' => '¿Mejores dúos para subir de Oro a Platino?',
                    'body' => 'Estoy jugando bastante con un amigo y queremos subir juntos, pero nos está costando cerrar las rondas. Normalmente usamos Raze y Omen. ¿Qué combinaciones les han funcionado mejor en dúo? Buscamos algo que no dependa de que el resto del equipo haga milagros.',
                    'pinned' => false,
                    'replies' => [
                        [$luna, 'Para mí el dúo que mejor funciona ahora es duelista + iniciador. Prueben Raze con Fade o Sova: si el iniciador da información, el duelista puede entrar con ventaja. Y hablen antes de gastar las habilidades.'],
                        [$razor, 'Otra opción es controlador + centinela y jugar rondas lentas. No necesitan ganar todas por aim; a veces ganar el mapa y forzar rotaciones es suficiente. ¿Qué mapa les está costando más?'],
                        [$mika, 'No subestimen el poder de una buena llamada. Nosotros empezamos a ganar más cuando dejamos de decir “van por ahí” y empezamos a dar información concreta: cuántos, dónde y con qué arma.'],
                    ],
                ],
                [
                    'community' => $nightOwls,
                    'author' => $luna,
                    'title' => 'Guía rápida: comunicación que sí ayuda en ranked',
                    'body' => "He visto muchas partidas donde hay buena intención pero la información llega tarde o es ambigua. Les dejo una guía corta de lo que nos funciona:\n\n1. Digan el número de enemigos, no “hay muchos”.\n2. Nombren la zona con el callout del mapa.\n3. Si van a rotar, avisen antes de salir.\n4. No den órdenes a gritos; propongan y escuchen.\n\nLa diferencia entre “van por B” y “tres por B, uno con spike, yo cubro puerta” es enorme.",
                    'pinned' => true,
                    'replies' => [
                        [$demo, 'Esto debería estar fijado en todas las comunidades. La cantidad de veces que “cuidado” significa absolutamente nada...'],
                        [$nox, 'Añadiría: no llenen el chat de voz con lo que ven en el stream. Si están muertos, den información útil y dejen jugar a los vivos.'],
                    ],
                ],
                [
                    'community' => $blockhaven,
                    'author' => $tavo,
                    'title' => 'Mi granja de hierro no rinde: ¿qué estoy haciendo mal?',
                    'body' => 'Hice una granja de hierro siguiendo un tutorial, pero produce muy poco. Está a 80 bloques de altura, tiene tres aldeanos y un zombi, y no hay camas cerca. El pueblo está a unos 90 bloques. ¿Puede ser que los aldeanos estén vinculados a la aldea equivocada? No quiero talar media aldea para probar.',
                    'pinned' => false,
                    'replies' => [
                        [$luna, 'Muy probablemente sí: si hay camas o estaciones de trabajo cerca, los aldeanos se vinculan a la aldea más cercana. Aísla el módulo al menos a 100 bloques de cualquier aldea y vuelve a poner las camas dentro. También revisa que el zombi no esté demasiado cerca de la zona de descanso.'],
                        [$vale, 'Y revisa la versión. Algunos diseños cambiaron con las actualizaciones. Si quieres, pásame una captura de la zona y lo miramos juntos en el servidor.'],
                    ],
                ],
                [
                    'community' => $laGrieta,
                    'author' => $sergio,
                    'title' => '¿Cómo evitar el tilt después de tres derrotas seguidas?',
                    'body' => 'Ayer perdí tres seguidas y acabé jugando una cuarta que no disfruté nada. Sé que debería parar, pero siempre pienso “una más y remonto”. ¿Qué hacen ustedes para cortar esa espiral? Busco consejos reales, no “solo juega mejor”.',
                    'pinned' => false,
                    'replies' => [
                        [$razor, 'Regla de dos: dos derrotas seguidas y salgo de la cola, aunque la última haya sido injusta. Voy a ARAM, veo un vídeo o cierro el juego. La cuarta partida casi nunca es la buena.'],
                        [$demo, 'A mí me ayuda tener una lista de reproducción separada para “modo tilt”. También dejar de mirar el LP después de cada partida. El rango sube solo si juegas bien, no si juegas más enojado.'],
                        [$mika, 'Y si el problema es el chat, silenciar a todo el mundo al inicio. No pierdes nada útil y te ahorras leer cosas que no aportan.'],
                    ],
                ],
                [
                    'community' => $mesaDeRol,
                    'author' => $iris,
                    'title' => 'Buscamos un cuarto para campaña los viernes (hora España/México)',
                    'body' => 'Estamos a punto de empezar una campaña nueva de Baldur\'s Gate 3 y nos falta una persona. Jugamos los viernes a las 20:00 hora de España, que son las 12:00 en Ciudad de México. Buscamos a alguien que disfrute el rol, respete los turnos y no tenga problema con un grupo pequeño. No hace falta experiencia previa.',
                    'pinned' => false,
                    'replies' => [
                        [$mika, 'Me interesa muchísimo, pero solo podría los viernes alternos por trabajo. Si les sirve alguien que entre como personaje recurrente, cuenten conmigo.'],
                        [$demo, 'A mí me encantaría, aunque nunca he jugado una campaña completa. ¿Se puede empezar con un personaje sencillo? Prometo no ser un murder hobo.'],
                    ],
                ],
                [
                    'community' => $quietCorner,
                    'author' => $nox,
                    'title' => 'Rutina de aim de 15 minutos antes de premier',
                    'body' => 'Comparto la rutina que uso antes de jugar premier: 5 minutos de aim con el mapa de siempre, 3 minutos de counter-strafe, 2 de flicks y 5 de deathmatch. No es magia, pero me ayuda a entrar caliente y con la muñeca suelta. ¿Qué rutina usan ustedes?',
                    'pinned' => false,
                    'replies' => [
                        [$sergio, 'Muy parecida, pero yo cambio el deathmatch por un mapa de headshots personalizado. Y si llego cansado, prefiero no jugar premier: no vale la pena perder puntos por inercia.'],
                    ],
                ],
            ];

            $threads = collect();

            foreach ($threadSpecs as $spec) {
                $thread = Thread::query()->create([
                    'community_id' => $spec['community']->id,
                    'user_id' => $spec['author']->id,
                    'title' => $spec['title'],
                    'body' => $spec['body'],
                    'is_pinned' => $spec['pinned'],
                    'is_locked' => false,
                    'views_count' => fake()->numberBetween(30, 520),
                    'last_activity_at' => now()->subHours(fake()->numberBetween(1, 30)),
                ]);

                $likers = $players->shuffle()->take(3);
                $thread->likes()->syncWithoutDetaching($likers->pluck('id')->all());

                foreach ($spec['replies'] as [$replyAuthor, $replyBody]) {
                    $thread->replies()->create([
                        'user_id' => $replyAuthor->id,
                        'body' => $replyBody,
                    ]);
                }

                $thread->update(['last_activity_at' => now()->subHours(fake()->numberBetween(0, 10))]);
                $threads->push($thread);
            }

            $friendships = [
                [$demo, $luna, 'accepted'],
                [$demo, $razor, 'accepted'],
                [$demo, $iris, 'accepted'],
                [$luna, $mika, 'accepted'],
                [$luna, $tavo, 'accepted'],
                [$razor, $sergio, 'accepted'],
                [$mika, $vale, 'accepted'],
                [$nox, $sergio, 'accepted'],
                [$sergio, $demo, 'pending'],
                [$vale, $demo, 'pending'],
                [$demo, $nox, 'pending'],
                [$tavo, $luna, 'pending'],
            ];

            foreach ($friendships as [$requester, $addressee, $status]) {
                Friendship::query()->create([
                    'requester_id' => $requester->id,
                    'addressee_id' => $addressee->id,
                    'status' => $status,
                    'accepted_at' => $status === 'accepted' ? now()->subDays(fake()->numberBetween(2, 60)) : null,
                    'created_at' => now()->subDays(fake()->numberBetween(1, 30)),
                    'updated_at' => now(),
                ]);
            }

            DirectMessage::query()->create([
                'sender_id' => $luna->id,
                'recipient_id' => $demo->id,
                'body' => '¿Jugamos unas ranked esta noche? Necesito un dúo que no se tiltee conmigo.',
                'read_at' => now()->subMinutes(50),
                'created_at' => now()->subHours(2),
                'updated_at' => now()->subHours(2),
            ]);
            DirectMessage::query()->create([
                'sender_id' => $demo->id,
                'recipient_id' => $luna->id,
                'body' => '¡Claro! A las 9 me viene bien. Llevo toda la semana sin jugar, avísame si ves que estoy muy oxidado.',
                'read_at' => now()->subMinutes(40),
                'created_at' => now()->subHours(1)->subMinutes(50),
                'updated_at' => now()->subHours(1)->subMinutes(50),
            ]);
            DirectMessage::query()->create([
                'sender_id' => $luna->id,
                'recipient_id' => $demo->id,
                'body' => 'Perfecto. Te espero en la sala de voz de NightOwls. Trae agua y paciencia para los random.',
                'read_at' => null,
                'created_at' => now()->subMinutes(25),
                'updated_at' => now()->subMinutes(25),
            ]);
            DirectMessage::query()->create([
                'sender_id' => $razor->id,
                'recipient_id' => $demo->id,
                'body' => 'Vi tu tema en el foro. Si quieres, mañana probamos un par de composiciones en flex.',
                'read_at' => null,
                'created_at' => now()->subMinutes(15),
                'updated_at' => now()->subMinutes(15),
            ]);

            $sessionSpecs = [
                [
                    'community' => $nightOwls,
                    'host' => $demo,
                    'game' => $games['valorant'],
                    'title' => 'Ranked nocturno con buena vibra',
                    'description' => 'Sesión de ranked para subir un par de partidas sin presión. Buscamos comunicación clara y ganas de aprender. Nivel Oro/Platino aproximado, pero lo importante es el ambiente.',
                    'scheduled_at' => now()->addDay()->setTime(21, 30),
                    'max_players' => 5,
                    'voice_chat' => true,
                    'members' => [$demo, $luna, $razor, $mika],
                ],
                [
                    'community' => $blockhaven,
                    'host' => $luna,
                    'game' => $games['minecraft'],
                    'title' => 'Construyamos el distrito flotante',
                    'description' => 'Sesión de construcción cooperativa para empezar el distrito flotante del servidor. Traigan bloques, ideas y paciencia. Habrá sala de voz para decidir el diseño y repartir tareas.',
                    'scheduled_at' => now()->addDays(2)->setTime(20, 0),
                    'max_players' => 6,
                    'voice_chat' => true,
                    'members' => [$luna, $tavo, $vale, $demo],
                ],
                [
                    'community' => $laGrieta,
                    'host' => $razor,
                    'game' => $games['league-of-legends'],
                    'title' => 'Flex sin tilteo: tarde de cola flexible',
                    'description' => 'Vamos a jugar flex con la regla de dos derrotas: si perdemos dos seguidas, cambiamos a ARAM o cerramos. Buscamos gente con micrófono y ganas de jugar en equipo.',
                    'scheduled_at' => now()->addDays(3)->setTime(22, 0),
                    'max_players' => 5,
                    'voice_chat' => true,
                    'members' => [$razor, $demo, $sergio, $nox],
                ],
                [
                    'community' => $mesaDeRol,
                    'host' => $iris,
                    'game' => $games['baldurs-gate-3'],
                    'title' => 'One-shot: La torre de cristal',
                    'description' => 'One-shot de nivel 5 para probar el grupo antes de la campaña larga. Personajes pregenerados disponibles. Solo necesitas ganas de rolear y respetar los turnos. Habrá voz para narrar.',
                    'scheduled_at' => now()->addDays(4)->setTime(19, 0),
                    'max_players' => 4,
                    'voice_chat' => true,
                    'members' => [$iris, $mika],
                ],
                [
                    'community' => null,
                    'host' => $nox,
                    'game' => $games['counter-strike-2'],
                    'title' => 'Tarde de premier relajada',
                    'description' => 'Partidas de premier sin exigencias. Aviso: aquí se juega para pasar el rato, no para gritarle a nadie. Si te enojas, mejor no vengas.',
                    'scheduled_at' => now()->subDays(2)->setTime(18, 0),
                    'max_players' => 5,
                    'voice_chat' => false,
                    'members' => [$nox, $sergio],
                ],
            ];

            $sessions = collect();

            foreach ($sessionSpecs as $spec) {
                $coopSession = CoopSession::query()->create([
                    'community_id' => $spec['community']?->id,
                    'host_id' => $spec['host']->id,
                    'game_id' => $spec['game']->id,
                    'title' => $spec['title'],
                    'description' => $spec['description'],
                    'platform' => $spec['game']->slug === 'valorant' ? 'PC' : 'Crossplay',
                    'skill_level' => 'casual',
                    'scheduled_at' => $spec['scheduled_at'],
                    'max_players' => $spec['max_players'],
                    'voice_chat' => $spec['voice_chat'],
                    'room' => CoopSession::generateRoom(),
                    'status' => 'open',
                ]);

                foreach ($spec['members'] as $member) {
                    CoopSessionMember::query()->create([
                        'coop_session_id' => $coopSession->id,
                        'user_id' => $member->id,
                        'joined_at' => now()->subHours(fake()->numberBetween(1, 20)),
                    ]);
                }

                $sessions->push($coopSession);
            }

            Call::query()->create([
                'caller_id' => $demo->id,
                'recipient_id' => $luna->id,
                'room' => Call::generateRoom(),
                'status' => 'ended',
                'started_at' => now()->subHours(4),
                'ended_at' => now()->subHours(4)->addMinutes(28),
                'created_at' => now()->subHours(4),
                'updated_at' => now()->subHours(4)->addMinutes(28),
            ]);
            Call::query()->create([
                'caller_id' => $razor->id,
                'recipient_id' => $demo->id,
                'room' => Call::generateRoom(),
                'status' => 'ended',
                'started_at' => now()->subDay(),
                'ended_at' => now()->subDay()->addMinutes(12),
                'created_at' => now()->subDay(),
                'updated_at' => now()->subDay()->addMinutes(12),
            ]);

            $demoThread = $threads->first();
            $lolThread = $threads->get(3);

            UserNotification::query()->create([
                'user_id' => $demo->id,
                'actor_id' => $sergio->id,
                'type' => 'friend_request',
                'title' => 'Nueva solicitud de amistad',
                'body' => 'Sergio GG quiere unirse a tu squad.',
                'url' => route('friends.index'),
                'read_at' => null,
                'created_at' => now()->subMinutes(18),
                'updated_at' => now()->subMinutes(18),
            ]);
            UserNotification::query()->create([
                'user_id' => $demo->id,
                'actor_id' => $luna->id,
                'type' => 'thread_reply',
                'title' => 'Nueva respuesta en tu tema',
                'body' => 'Luna Kitsune respondió a “'.$demoThread->title.'”.',
                'url' => route('threads.show', $demoThread),
                'read_at' => null,
                'created_at' => now()->subMinutes(42),
                'updated_at' => now()->subMinutes(42),
            ]);
            UserNotification::query()->create([
                'user_id' => $demo->id,
                'actor_id' => $luna->id,
                'type' => 'session_join',
                'title' => 'Nuevo jugador en tu partida',
                'body' => 'Luna Kitsune se unió a “Ranked nocturno con buena vibra”.',
                'url' => route('sessions.show', $sessions->first()),
                'read_at' => null,
                'created_at' => now()->subMinutes(55),
                'updated_at' => now()->subMinutes(55),
            ]);
            UserNotification::query()->create([
                'user_id' => $demo->id,
                'actor_id' => $razor->id,
                'type' => 'community_join',
                'title' => 'Bienvenido a La Grieta Tranquila',
                'body' => 'Tu membresía fue aprobada por el equipo de la comunidad.',
                'url' => route('communities.show', $laGrieta),
                'read_at' => now()->subHours(3),
                'created_at' => now()->subDay(),
                'updated_at' => now()->subHours(3),
            ]);
            UserNotification::query()->create([
                'user_id' => $demo->id,
                'actor_id' => $admin->id,
                'type' => 'report',
                'title' => 'Gracias por cuidar la comunidad',
                'body' => 'Revisamos tu denuncia y tomamos las medidas necesarias.',
                'url' => route('notifications.index'),
                'read_at' => now()->subDays(2),
                'created_at' => now()->subDays(3),
                'updated_at' => now()->subDays(2),
            ]);

            Report::query()->create([
                'reporter_id' => $mika->id,
                'reportable_type' => Thread::class,
                'reportable_id' => $lolThread->id,
                'reason' => 'spam',
                'details' => 'Este tema está siendo compartido con el mismo enlace en varias comunidades. Parece promoción encubierta.',
                'status' => 'pending',
                'created_at' => now()->subHours(5),
                'updated_at' => now()->subHours(5),
            ]);

            UserNotification::query()->create([
                'user_id' => $admin->id,
                'actor_id' => $mika->id,
                'type' => 'report',
                'title' => 'Nueva denuncia recibida',
                'body' => 'Mika Snap envió una denuncia que requiere revisión.',
                'url' => route('admin.reports.index'),
                'read_at' => null,
                'created_at' => now()->subHours(5),
                'updated_at' => now()->subHours(5),
            ]);
        });
    }
}
