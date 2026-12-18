<?php
if (!defined('ABSPATH')) { exit; }

// Solo se traduce la historia solicitada. El calendario de administración las edita todas.
if (!function_exists('a21ef_historia')) {
  function a21ef_historia($id) {
    switch ($id) {
      case 'noel': return __('At Christmas, a phone call can be a gift too. Who would you like to call today?', 'a21-efemerides');
      case 'reyes': return __('On 5 January, families across Spain watch the Three Kings parade. Many children leave their shoes out before bed and look for presents beside them in the morning.', 'a21-efemerides');
      case 'inocentes': return __('December 28 is a day for gentle pranks in Spain. Watch your back for a paper figure!', 'a21-efemerides');
      case 'andalucia': return __('The region commemorates the referendum on Andalusian autonomy.', 'a21-efemerides');
      case 'carnaval': return __('Carnival fills streets with costumes, music and satire before Lent.', 'a21-efemerides');
      case 'santa': return __('The week between Palm Sunday and Easter brings centuries of music and art into the streets.', 'a21-efemerides');
      case 'quijote': return __('World Book Day celebrates readers, writers and the stories that travel between them.', 'a21-efemerides');
      case 'astrobot': return __('May the fourth sounds like May the Force, the opening words of a famous Star Wars greeting. That is why fans celebrate on 4 May.', 'a21-efemerides');
      case 'perseidas': return __('The Earth crosses a trail left by comet Swift–Tuttle. Look for meteors away from city lights.', 'a21-efemerides');
      case 'liridas': return __('April brings meteors that seem to radiate from Lyra, near Vega.', 'a21-efemerides');
      case 'orionidas': return __('Particles from Halley’s comet create bright streaks that seem to come from Orion.', 'a21-efemerides');
      case 'geminidas': return __('Each December, Earth crosses a trail of debris from the asteroid Phaethon. As the grains enter our atmosphere, they leave bright streaks that seem to come from Gemini. Look up from a dark place with the naked eye.', 'a21-efemerides');
      case 'programador': return __('Day 256 celebrates programmers. A byte has 256 possible values.', 'a21-efemerides');
      case 'gato': return __('Carved pumpkins turn into lanterns for a night of costumes and ghost stories.', 'a21-efemerides');
      case 'backup': return __('Imagine deleting a file by mistake. Could you get it back? Restoring a test file is a simple way to check a backup.', 'a21-efemerides');
      case 'web': return __('CERN made the software behind the Web freely available for others to build on.', 'a21-efemerides');
      case 'wp': return __('WordPress began as a blogging project and grew into a platform for websites and shops.', 'a21-efemerides');
      case 'php': return __('PHP started as tools for a personal home page. It now powers platforms like WordPress.', 'a21-efemerides');
      case 'woo': return __('WooCommerce brought product catalogues, carts and orders into WordPress.', 'a21-efemerides');
      case 'chatgpt': return __('ChatGPT brought conversational AI to a broad audience through a simple text box.', 'a21-efemerides');
      case 'claude': return __('Anthropic introduced Claude as an assistant for conversation and writing.', 'a21-efemerides');
      case 'gemini': return __('Google renamed its conversational assistant Bard to Gemini.', 'a21-efemerides');
      case 'grok': return __('Grok joined the wave of conversational assistants with a playful tone.', 'a21-efemerides');
      case 'unix': return __('Some systems count seconds since 1970 using a signed 32-bit number. That counter reaches its limit in January 2038.', 'a21-efemerides');
      case 'medida': return __('Metrology makes measurements comparable between laboratories, factories and homes.', 'a21-efemerides');
      case 'segundo': return __('On some days, 23:59:59 UTC was followed by 23:59:60. That extra second helped keep our clocks in step with the rotation of the Earth.', 'a21-efemerides');
      case 'adelanto': return __('When clocks go forward, check appointments across time zones.', 'a21-efemerides');
      case 'atraso': return __('When the clocks go back, the same time occurs twice. If a meeting falls in that hour, specify whether it takes place before or after the change.', 'a21-efemerides');
      case 'iphone': return __('The first iPhone combined a phone, music player and web browser with a touch interface.', 'a21-efemerides');
      case 'logica': return __('Logic connects philosophy and computing. Even a search combining two conditions uses it.', 'a21-efemerides');
      case 'drupalwiki': return __('Wikipedia and Drupal share a birthday. One brings people together to write an encyclopedia. The other helps teams build and maintain websites.', 'a21-efemerides');
      case 'privacidad': return __('Data Protection Day invites us to check what information we share and why.', 'a21-efemerides');
      case 'internetsegura': return __('Safer Internet Day encourages families and educators to talk about online life.', 'a21-efemerides');
      case 'mujerciencia': return __('This day celebrates women in science and encourages girls to explore research careers.', 'a21-efemerides');
      case 'ingenieria': return __('Engineering turns scientific ideas into solutions for everyday needs.', 'a21-efemerides');
      case 'propuestaweb': return __('Tim Berners-Lee proposed linking documents to help researchers at CERN share information.', 'a21-efemerides');
      case 'aprendizaje': return __('Digital learning can bring a classroom to anyone with a connection.', 'a21-efemerides');
      case 'agua': return __('Water is essential to daily life and also helps cool some data centres.', 'a21-efemerides');
      case 'meteo': return __('Forecasts combine measurements from weather stations, satellites and computer models.', 'a21-efemerides');
      case 'git': return __('A commit records a set of changes in Git. The first one started a history that lets developers see what changed, who changed it and why.', 'a21-efemerides');
      case 'gagarin': return __('Yuri Gagarin orbited Earth aboard Vostok 1.', 'a21-efemerides');
      case 'genoma': return __('Researchers across the world worked together to read the human genetic blueprint.', 'a21-efemerides');
      case 'luz': return __('Light carries data through the optical fibres that connect cities and continents.', 'a21-efemerides');
      case 'telecom': return __('From telegraphs to mobile networks, common standards make communication possible.', 'a21-efemerides');
      case 'accesibilidad': return __('Try navigating a website using only a keyboard to see why visible focus matters.', 'a21-efemerides');
      case 'ambiente': return __('Repairing a device can extend its useful life and reduce electronic waste.', 'a21-efemerides');
      case 'tereshkova': return __('Valentina Tereshkova orbited Earth aboard Vostok 6.', 'a21-efemerides');
      case 'turing': return __('Alan Turing explored the limits of computation and the idea of machine intelligence.', 'a21-efemerides');
      case 'linux': return __('Linus Torvalds announced a project that grew into the Linux kernel.', 'a21-efemerides');
      case 'chrome': return __('Chrome helped make the browser a place to run complex applications.', 'a21-efemerides');
      case 'google': return __('A university project to organize web search became a company.', 'a21-efemerides');
      case 'polilla': return __('A moth trapped in a relay disrupted a computer. The team taped it into the logbook. Engineers already called faults bugs, but this one really had wings.', 'a21-efemerides');
      case 'ozono': return __('Stratospheric ozone absorbs much of the ultraviolet radiation from the Sun.', 'a21-efemerides');
      case 'nasa': return __('NASA began operations to investigate flight and explore space.', 'a21-efemerides');
      case 'rayosx': return __('X-rays let doctors see bones without surgery.', 'a21-efemerides');
      case 'firefox': return __('Firefox brought tabbed browsing and extensions to a wider public.', 'a21-efemerides');
      case 'diaciencia': return __('Science thrives when people share results that others can check.', 'a21-efemerides');
      case 'windows': return __('Early Windows brought a graphical interface to computers running MS-DOS.', 'a21-efemerides');
      case 'darwin': return __('Darwin described how natural selection can change populations over generations.', 'a21-efemerides');
      case 'sms': return __('The first SMS carried a Christmas greeting from a computer to a phone.', 'a21-efemerides');
      case 'github': return __('GitHub gave developers a meeting place to share code and review changes.', 'a21-efemerides');
      case 'dominio': return __('The first .com domain was registered before the Web existed.', 'a21-efemerides');
      case 'ethernet': return __('Ethernet grew from an idea for connecting computers in a local network.', 'a21-efemerides');
      case 'ipvseis': return __('IPv6 expands the number of addresses available to devices on the Internet.', 'a21-efemerides');
      case 'appstore': return __('The App Store made it possible to install third-party applications directly on an iPhone.', 'a21-efemerides');
      case 'jquery': return __('jQuery simplified JavaScript tasks across different browsers.', 'a21-efemerides');
      case 'css': return __('A style sheet tells your browser how to display a page. With CSS you can change the colours, fonts and layout without editing the text.', 'a21-efemerides');
      case 'pdf': return __('PDF helps preserve the layout of a document across different computers.', 'a21-efemerides');
      case 'arpanet': return __('The plan was to send LOGIN between two computers. Only LO got through before the system stopped. That was the first message on ARPANET, a precursor to the Internet.', 'a21-efemerides');
      case 'bitcoin': return __('An early bitcoin transaction sent coins from Satoshi Nakamoto to Hal Finney.', 'a21-efemerides');
      case 'ethereum': return __('Ethereum lets developers run programs known as smart contracts on a shared network.', 'a21-efemerides');
      case 'letsencrypt': return __('Let’s Encrypt helped automate the certificates needed for HTTPS.', 'a21-efemerides');
      case 'joomla': return __('Joomla launched as a community project for managing web content.', 'a21-efemerides');
      case 'instagram': return __('Instagram made it easy to publish photos from a phone and add filters.', 'a21-efemerides');
      case 'morris': return __('In 1988, a program called the Morris worm spread from computer to computer over the Internet. So many copies accumulated that some machines could barely run.', 'a21-efemerides');
      case 'aes': return __('AES is a standard for encrypting data. For example, it can protect the files on a laptop so that someone who finds it cannot simply read them.', 'a21-efemerides');
      case 'facebook': return __('Facebook began as a social network for university students.', 'a21-efemerides');
      case 'twitter': return __('A short post opened the history of Twitter, later renamed X.', 'a21-efemerides');
      case 'linkedin': return __('LinkedIn connects people through their work and professional interests.', 'a21-efemerides');
      case 'gatos': return __('International Cat Day celebrates the cats we live with. Give them a quiet hideaway and a few minutes of play today.', 'a21-efemerides');
      case 'aspirador': return __('On 18 September 2002 iRobot introduced Roomba. A household chore became an everyday example of robotics.', 'a21-efemerides');
      case 'wannacry': return __('On 12 May 2017 ransomware disrupted organizations across the world, including the British health service. When did you last test a backup?', 'a21-efemerides');
      case 'videofalsa': return __('On 26 June 2024 Hong Kong authorities explained a fraud reported in January. A video meeting had been fabricated. A separate call can help confirm payment requests.', 'a21-efemerides');
      case 'extorsion': return __('On 27 August 2025 Anthropic reported a campaign involving data theft and extortion assisted by AI. A response plan starts with knowing whom to contact.', 'a21-efemerides');
      case 'dyn': return __('When you type a domain name, DNS finds its address. On 21 October 2016, an attack on DNS provider Dyn made many sites hard to reach even when their servers were running.', 'a21-efemerides');
      case 'espionaje': return __('On 13 November 2025 Anthropic described an espionage operation it had detected in September. The company reported that AI agents carried out part of the work.', 'a21-efemerides');
      case 'andy': return __('Today we celebrate another year of this domain. Thanks for being part of its story.', 'a21-efemerides');
    }
    return '';
  }
}
