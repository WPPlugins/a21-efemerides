<?php
if (!defined('ABSPATH')) { exit; }

if (!function_exists('a21ef_origen')) {
  function a21ef_origen() {
    return ['segundo' => 1972, 'web' => 1993, 'wp' => 2003, 'php' => 1995, 'woo' => 2011,
      'chatgpt' => 2022, 'claude' => 2023, 'gemini' => 2024, 'grok' => 2023];
  }
}
// La tabla cuenta fechas efectivas, incluidas las interrupciones de las lluvias.
if (!function_exists('a21ef_ficha')) {
  function a21ef_ficha($id) {
    switch ($id) {
      case 'unix': return [__('Alarm clock', 'a21-efemerides'), __('The year 2038 problem', 'a21-efemerides'),
        __('On 19 January 2038 some 32-bit clocks may jump back to 1901.', 'a21-efemerides'), __('Time flies!', 'a21-efemerides')];
      case 'medida': return [__('Alarm clock', 'a21-efemerides'), __('World Metrology Day', 'a21-efemerides'),
        __('My clock is precise. You’re the one who’s late!', 'a21-efemerides'), __('Time flies!', 'a21-efemerides')];
      case 'segundo': return [__('Alarm clock', 'a21-efemerides'), __('First leap second', 'a21-efemerides'),
        __('In 1972, 23:59:60 was real. No firmware update required!', 'a21-efemerides'), __('Time flies!', 'a21-efemerides')];
      case 'adelanto': return [__('Alarm clock', 'a21-efemerides'), __('Clocks go forward', 'a21-efemerides'),
        __('{when} – clocks forward from {from} to {to}. Coffee?', 'a21-efemerides'), __('Time flies!', 'a21-efemerides')];
      case 'atraso': return [__('Alarm clock', 'a21-efemerides'), __('Clocks go back', 'a21-efemerides'),
        __('{when} – clocks back from {from} to {to}. Enjoy the extra time!', 'a21-efemerides'), __('Time flies!', 'a21-efemerides')];
      case 'noel': return [__('Santa Claus', 'a21-efemerides'), __('Merry Christmas!', 'a21-efemerides'), __('I’ve got a present for you. Where did I park the sleigh?', 'a21-efemerides'), __('See you next Christmas!', 'a21-efemerides')];
      case 'reyes': return [__('The Three Kings', 'a21-efemerides'), __('The Three Kings', 'a21-efemerides'), __('Gold, frankincense… who has the list?', 'a21-efemerides'), __('See you at the next parade!', 'a21-efemerides')];
      case 'inocentes': return [__('The Kings and the prankster', 'a21-efemerides'), __('Holy Innocents’ Day', 'a21-efemerides'), __('Looks like I’m getting coal this year.', 'a21-efemerides'), __('Let’s go before he notices!', 'a21-efemerides')];
      case 'andalucia': return [__('Flamenco dancer', 'a21-efemerides'), __('Happy Andalusia Day!', 'a21-efemerides'), __('Clap along, everyone’s dancing today!', 'a21-efemerides'), __('See you soon, darling!', 'a21-efemerides')];
      case 'carnaval': return [__('Carnival drummer', 'a21-efemerides'), __('It’s Carnival!', 'a21-efemerides'), __('If I sing off-key, clear the cache.', 'a21-efemerides'), __('Catch you on the next beat!', 'a21-efemerides')];
      case 'santa': return [__('Procession drummer', 'a21-efemerides'), __('Holy Week', 'a21-efemerides'), __('A drum roll and we march on.', 'a21-efemerides'), __('Until the next drum roll!', 'a21-efemerides')];
      case 'quijote': return [__('Don Quixote', 'a21-efemerides'), __('World Book Day', 'a21-efemerides'), __('Just one more chapter…', 'a21-efemerides'), __('Until our next adventure!', 'a21-efemerides')];
      case 'astrobot': return [__('Galactic robot', 'a21-efemerides'), __('Star Wars Day', 'a21-efemerides'), __('May the code be with you.', 'a21-efemerides'), __('See you in the next galaxy!', 'a21-efemerides')];
      case 'perseidas': return [__('Perseids', 'a21-efemerides'), __('Perseids', 'a21-efemerides'), __('Make a wish before it’s gone!', 'a21-efemerides'), __('Until the next shooting star!', 'a21-efemerides')];
      case 'liridas': return [__('Lyrids', 'a21-efemerides'), __('Lyrids', 'a21-efemerides'), __('That wasn’t a satellite either.', 'a21-efemerides'), __('See you under the stars!', 'a21-efemerides')];
      case 'orionidas': return [__('Orionids', 'a21-efemerides'), __('Orionids', 'a21-efemerides'), __('Orion just lost another spark!', 'a21-efemerides'), __('Until the next clear night!', 'a21-efemerides')];
      case 'geminidas': return [__('Geminids', 'a21-efemerides'), __('Geminids', 'a21-efemerides'), __('I made two wishes. Just in case.', 'a21-efemerides'), __('Off to make another wish!', 'a21-efemerides')];
      case 'programador': return [__('Coding robot', 'a21-efemerides'), __('Programmers’ Day', 'a21-efemerides'), __('Hello, world!', 'a21-efemerides'), __('See you at the next commit!', 'a21-efemerides')];
      case 'gato': return [__('Halloween pumpkin', 'a21-efemerides'), __('Halloween', 'a21-efemerides'), __('Trick or cache?', 'a21-efemerides'), __('Until the next scare!', 'a21-efemerides')];
      case 'backup': return [__('Backup', 'a21-efemerides'), __('World Backup Day', 'a21-efemerides'), __('I even keep a backup of my backup.', 'a21-efemerides'), __('Taking my backup with me!', 'a21-efemerides')];
      case 'web': return [__('Two computers', 'a21-efemerides'), __('Open web anniversary', 'a21-efemerides'), __('Could you send me the link?', 'a21-efemerides'), __('Let’s stay connected!', 'a21-efemerides')];
      case 'wp': return [__('WordPress anniversary', 'a21-efemerides'), __('WordPress anniversary', 'a21-efemerides'), __('{edad} years of publishing!', 'a21-efemerides'), __('See you in the next post!', 'a21-efemerides')];
      case 'php': return [__('PHP elephant', 'a21-efemerides'), __('PHP anniversary', 'a21-efemerides'), __('It’s always the semicolon.', 'a21-efemerides'), __('See you at the next function!', 'a21-efemerides')];
      case 'woo': return [__('WooCommerce cart', 'a21-efemerides'), __('WooCommerce anniversary', 'a21-efemerides'), __('My first abandoned cart!', 'a21-efemerides'), __('See you in the shop!', 'a21-efemerides')];
      case 'chatgpt': return [__('Robot and Chati', 'a21-efemerides'), __('ChatGPT anniversary', 'a21-efemerides'), __('Hi, Chati. Remember me?', 'a21-efemerides'), __('See you in another chat!', 'a21-efemerides')];
      case 'claude': return [__('Typewriter', 'a21-efemerides'), __('Claude anniversary', 'a21-efemerides'), __('Just a moment, I’m looking for the right word.', 'a21-efemerides'), __('See you on the next page!', 'a21-efemerides')];
      case 'gemini': return [__('Gem', 'a21-efemerides'), __('Gemini anniversary', 'a21-efemerides'), __('Twice the sparkle today.', 'a21-efemerides'), __('See you next orbit!', 'a21-efemerides')];
      case 'grok': return [__('Grok and the astronomer', 'a21-efemerides'), __('Grok anniversary', 'a21-efemerides'), __('Did you wish for a star or an update?', 'a21-efemerides'), __('Over and out!', 'a21-efemerides')];
      case 'iphone': return [__('Presenter', 'a21-efemerides'), __('The first iPhone', 'a21-efemerides'),
        __('Apple unveils the iPhone.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'logica': return [__('Presenter', 'a21-efemerides'), __('World Logic Day', 'a21-efemerides'),
        __('True or false? Today we celebrate the art of reasoning.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'drupalwiki': return [__('Presenter', 'a21-efemerides'), __('Wikipedia and Drupal', 'a21-efemerides'),
        __('Born on the very same day of the same year!', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'privacidad': return [__('Presenter', 'a21-efemerides'), __('Data Protection Day', 'a21-efemerides'),
        __('Your data deserves a little privacy too.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'internetsegura': return [__('Presenter', 'a21-efemerides'), __('Safer Internet Day', 'a21-efemerides'),
        __('Check where that link goes before you click.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'mujerciencia': return [__('Presenter', 'a21-efemerides'), __('Women and Girls in Science', 'a21-efemerides'),
        __('The next big question could be yours.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'ingenieria': return [__('Presenter', 'a21-efemerides'), __('World Engineering Day', 'a21-efemerides'),
        __('A good question can lead to a great invention.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'propuestaweb': return [__('Presenter', 'a21-efemerides'), __('The Web proposal', 'a21-efemerides'),
        __('Tim Berners-Lee proposes connecting documents with links.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'aprendizaje': return [__('Presenter', 'a21-efemerides'), __('Digital Learning Day', 'a21-efemerides'),
        __('What did you learn online today?', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'agua': return [__('Presenter', 'a21-efemerides'), __('World Water Day', 'a21-efemerides'),
        __('From cloud to tap, every drop has a story.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'meteo': return [__('Presenter', 'a21-efemerides'), __('World Meteorological Day', 'a21-efemerides'),
        __('Forecasts need good data too.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'git': return [__('Presenter', 'a21-efemerides'), __('The first Git commit', 'a21-efemerides'),
        __('Linus Torvalds saves the project’s first change.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'gagarin': return [__('Presenter', 'a21-efemerides'), __('First human spaceflight', 'a21-efemerides'),
        __('Yuri Gagarin orbits Earth.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'genoma': return [__('Presenter', 'a21-efemerides'), __('Human Genome Project', 'a21-efemerides'),
        __('Scientists announce the completion of the project.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'luz': return [__('Presenter', 'a21-efemerides'), __('International Day of Light', 'a21-efemerides'),
        __('Optical fibre brings light to your connection.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'telecom': return [__('Presenter', 'a21-efemerides'), __('World Telecommunication Day', 'a21-efemerides'),
        __('Which two places did you connect today?', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'accesibilidad': return [__('Presenter', 'a21-efemerides'), __('Global Accessibility Awareness Day', 'a21-efemerides'),
        __('Try using your website with just a keyboard.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'ambiente': return [__('Presenter', 'a21-efemerides'), __('World Environment Day', 'a21-efemerides'),
        __('Our planet needs maintenance too.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'tereshkova': return [__('Presenter', 'a21-efemerides'), __('First woman in space', 'a21-efemerides'),
        __('Valentina Tereshkova takes off aboard Vostok 6.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'turing': return [__('Presenter', 'a21-efemerides'), __('Alan Turing’s birthday', 'a21-efemerides'),
        __('A life that changed the history of computing.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'linux': return [__('Presenter', 'a21-efemerides'), __('Linux announced', 'a21-efemerides'),
        __('Torvalds introduces his project in a newsgroup.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'chrome': return [__('Presenter', 'a21-efemerides'), __('Google Chrome', 'a21-efemerides'),
        __('The first public browser beta is released.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'google': return [__('Presenter', 'a21-efemerides'), __('Google incorporated', 'a21-efemerides'),
        __('The search engine now has a company.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'polilla': return [__('Presenter', 'a21-efemerides'), __('A bug with wings', 'a21-efemerides'),
        __('A moth ended up in the Harvard Mark II logbook.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'ozono': return [__('Presenter', 'a21-efemerides'), __('World Ozone Day', 'a21-efemerides'),
        __('A thin layer with a huge job.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'nasa': return [__('Presenter', 'a21-efemerides'), __('NASA begins operations', 'a21-efemerides'),
        __('The space agency’s first day at work.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'rayosx': return [__('Presenter', 'a21-efemerides'), __('The discovery of X-rays', 'a21-efemerides'),
        __('Röntgen discovers a new way to look inside.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'firefox': return [__('Presenter', 'a21-efemerides'), __('Firefox 1.0', 'a21-efemerides'),
        __('The fox makes its first stable release.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'diaciencia': return [__('Presenter', 'a21-efemerides'), __('World Science Day', 'a21-efemerides'),
        __('A good question is half an experiment.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'windows': return [__('Presenter', 'a21-efemerides'), __('Windows 1.0', 'a21-efemerides'),
        __('Microsoft opens its first Windows.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'darwin': return [__('Presenter', 'a21-efemerides'), __('On the Origin of Species', 'a21-efemerides'),
        __('The first edition of Darwin’s book is published.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'sms': return [__('Presenter', 'a21-efemerides'), __('The first SMS', 'a21-efemerides'),
        __('It read “Merry Christmas”.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'github': return [__('Presenter', 'a21-efemerides'), __('GitHub opens its doors', 'a21-efemerides'),
        __('Code finds a home for teamwork.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'dominio': return [__('Presenter', 'a21-efemerides'), __('The first .com domain', 'a21-efemerides'),
        __('It was called symbolics.com.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'ethernet': return [__('Presenter', 'a21-efemerides'), __('The Ethernet proposal', 'a21-efemerides'),
        __('A memo describes how to link computers in a network.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'ipvseis': return [__('Presenter', 'a21-efemerides'), __('World IPv6 Launch', 'a21-efemerides'),
        __('The Internet expands its address space.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'appstore': return [__('Presenter', 'a21-efemerides'), __('The App Store', 'a21-efemerides'),
        __('Opening day brings 500 apps.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'jquery': return [__('Presenter', 'a21-efemerides'), __('jQuery 1.0', 'a21-efemerides'),
        __('Fewer lines to put the web in motion.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'css': return [__('Presenter', 'a21-efemerides'), __('CSS2 becomes a standard', 'a21-efemerides'),
        __('This chalkboard comes with a style sheet.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'pdf': return [__('Presenter', 'a21-efemerides'), __('PDF launches', 'a21-efemerides'),
        __('Acrobat and PDF arrive to help us share documents.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'arpanet': return [__('Presenter', 'a21-efemerides'), __('The first ARPANET message', 'a21-efemerides'),
        __('They meant to type LOGIN. They only got as far as LO.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'bitcoin': return [__('Presenter', 'a21-efemerides'), __('The first bitcoin transfer', 'a21-efemerides'),
        __('Satoshi sends 10 bitcoins to Hal Finney.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'ethereum': return [__('Presenter', 'a21-efemerides'), __('Ethereum goes live', 'a21-efemerides'),
        __('Frontier brings the network online.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'letsencrypt': return [__('Presenter', 'a21-efemerides'), __('First Let’s Encrypt certificate', 'a21-efemerides'),
        __('A website gets the initiative’s first certificate.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'joomla': return [__('Presenter', 'a21-efemerides'), __('Joomla! 1.0', 'a21-efemerides'),
        __('The content management system makes its public debut.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'instagram': return [__('Presenter', 'a21-efemerides'), __('Instagram', 'a21-efemerides'),
        __('Shall we take a group photo?', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'morris': return [__('Presenter', 'a21-efemerides'), __('The Morris worm', 'a21-efemerides'),
        __('A program spreads across the Internet in 1988.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'aes': return [__('Presenter', 'a21-efemerides'), __('AES becomes a standard', 'a21-efemerides'),
        __('An anniversary to celebrate in code.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'facebook': return [__('Presenter', 'a21-efemerides'), __('Facebook', 'a21-efemerides'),
        __('The social network launches at Harvard.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'twitter': return [__('Presenter', 'a21-efemerides'), __('The first tweet', 'a21-efemerides'),
        __('Jack Dorsey posts the first message on Twitter.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'linkedin': return [__('Presenter', 'a21-efemerides'), __('LinkedIn', 'a21-efemerides'),
        __('The professional network opens its doors.', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
      case 'gatos': return [a21ef_presentadora($id), __('International Cat Day', 'a21-efemerides'),
        __('Humans built this to clean. We booked a ride.', 'a21-efemerides'), __('My turn! You drove yesterday.', 'a21-efemerides')];
      case 'aspirador': return [a21ef_presentadora($id), __('Roomba anniversary', 'a21-efemerides'),
        __('The first Roomba was unveiled today. The cats took it from there.', 'a21-efemerides'), __('Which task would you automate in your business?', 'a21-efemerides')];
      case 'wannacry': return [a21ef_presentadora($id), __('WannaCry', 'a21-efemerides'),
        __('WannaCry disrupted hospitals around the world.', 'a21-efemerides'), __('How long would recovery take at your business?', 'a21-efemerides')];
      case 'videofalsa': return [a21ef_presentadora($id), __('A fake video call', 'a21-efemerides'),
        __('Hong Kong described how AI was used to impersonate colleagues.', 'a21-efemerides'), __('How do you confirm an urgent payment request?', 'a21-efemerides')];
      case 'extorsion': return [a21ef_presentadora($id), __('AI and digital extortion', 'a21-efemerides'),
        __('Anthropic reported an AI-assisted campaign targeting 17 or more organizations.', 'a21-efemerides'), __('Who would you call first if your data leaked?', 'a21-efemerides')];
      case 'dyn': return [a21ef_presentadora($id), __('The attack on Dyn', 'a21-efemerides'),
        __('An attack on a DNS provider made many sites unreachable.', 'a21-efemerides'), __('How would customers reach you if your site went down?', 'a21-efemerides')];
      case 'espionaje': return [a21ef_presentadora($id), __('AI and cyber espionage', 'a21-efemerides'),
        __('Anthropic reported a cyber espionage campaign using AI agents.', 'a21-efemerides'), __('Who watches your website while you sleep?', 'a21-efemerides')];
      case 'andy': return [__('Presenter', 'a21-efemerides'), a21ef_dominio() . ' · ' . __('Anniversary', 'a21-efemerides'),
        __('Thanks for stopping by!', 'a21-efemerides'), __('Until the next fun fact!', 'a21-efemerides')];
    }
    return [];
  }
}
if (!function_exists('a21ef_catalogo')) {
  function a21ef_catalogo() {
    $ids = ['noel', 'reyes', 'inocentes', 'andalucia', 'carnaval', 'santa', 'quijote', 'astrobot', 'perseidas', 'liridas', 'orionidas', 'geminidas', 'programador', 'gato', 'backup', 'web', 'wp', 'php', 'woo', 'chatgpt', 'claude', 'gemini', 'grok'];
    $ids = array_merge($ids, a21ef_relojes());
    return array_combine($ids, array_map('a21ef_ficha', $ids));
  }
}
if (!function_exists('a21ef_pizarras')) {
  function a21ef_pizarras($datos = null) {
    $datos = $datos ?? a21ef_leer();
    $web = a21ef_fecha_web(is_wp_error($datos) ? [] : $datos);
    $lista = [];
    foreach (a21ef_indice() as $id => [$fecha, $ano]) {
      if ($id === 'andy') {
        if (!$web) { continue; }
        $fecha = (string) (int) str_replace('-', '', substr($web, 5));
        $ano = (int) substr($web, 0, 4);
      }
      $fila = a21ef_ficha($id);
      $lista[$id] = [$fecha, $ano, $fila[1], $fila[2]];
    }
    return $lista;
  }
}

if (!function_exists('a21ef_campos')) {
  function a21ef_campos($id, $propias = []) {
    if (isset($propias[$id])) {
      return ['titulo' => $propias[$id]['nombre'], 'saludo' => __('Thanks for stopping by!', 'a21-efemerides'),
        'adios' => __('Until the next fun fact!', 'a21-efemerides')];
    }
    $fila = a21ef_ficha($id);
    if (!$fila) { return []; }
    $campos = ['titulo' => $fila[1], 'saludo' => $fila[2], 'adios' => $fila[3]];
    if ($id === 'noel') {
      $campos['lluvia'] = __('The Geminids! Those lights come from Phaethon, not my sleigh.', 'a21-efemerides');
    }
    if ($id === 'web') {
      $campos['izquierda'] = 'andy';
      $campos['derecha'] = '21';
    }
    if ($id === 'andy') { $campos['adios'] = a21ef_ficha('web')[3]; }
    return $campos;
  }
}

if (!function_exists('a21ef_presentadora')) {
  function a21ef_presentadora($id) {
    switch (a21ef_presenta($id)) {
      case 'ciber': return __('Cybersecurity specialist', 'a21-efemerides');
      case 'mascotas': return __('Mickey and Minnie', 'a21-efemerides');
      case 'ciencia': return __('Scientist', 'a21-efemerides');
      case 'codigo': return __('Developer', 'a21-efemerides');
      case 'robot': return __('Robot presenter', 'a21-efemerides');
      default: return __('Presenter', 'a21-efemerides');
    }
  }
}

// La página del día y la animación comparten el saludo, incluidas las coincidencias.
if (!function_exists('a21ef_saludo')) {
  function a21ef_saludo($id, $campos, $personal, $gem, $lluvia, $ano) {
    $frase = $gem ? $campos['lluvia'] : $campos['saludo'];
    if ($lluvia && !$gem && empty($personal[$id]['saludo'])) {
      switch ($id) {
        case 'quijote': $frase = __('Those are meteors, Sancho. Even giants cannot throw that far!', 'a21-efemerides'); break;
        case 'gato': $frase = __('I ordered a broom. Who sent all those shooting stars?', 'a21-efemerides'); break;
        case 'instagram': $frase = __('Tonight the sky needs no filter. Happy birthday, Instagram!', 'a21-efemerides'); break;
        case 'arpanet': $frase = __('A shooting star! That message got through in a flash.', 'a21-efemerides'); break;
        case 'ethereum': $frase = __('The sky is sending sparks. No transaction fee tonight!', 'a21-efemerides'); break;
      }
    }
    if ($id === 'unix' && $ano >= 2038 && empty($personal[$id]['saludo'])) {
      $frase = __('Some 32-bit clocks ran out of seconds in 2038.', 'a21-efemerides');
    }
    return $frase;
  }
}
