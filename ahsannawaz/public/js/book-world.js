/* The booking page below the desk: the globe with the real day and night, and the laptop that plays the call.
   The land is Natural Earth (public domain) as dots, the places are those of the time zones.
   Styles: css/premium-call.css. The free times come from js/book.js (window.deskBook). */
(() => {
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const mouse = matchMedia('(hover: hover) and (pointer: fine)').matches;
    const $ = (s, el = document) => el.querySelector(s);
    const $$ = (s, el = document) => [...el.querySelectorAll(s)];
    const rad = Math.PI / 180;

    /* ════════ The globe ════════ */
    const LAND = 'B4AAG5BABL4AAACTwAOQAZDgAX6ByzngYP/4f////gAAAH/////pAAAAH/+EQA3////4//4wABz////YCH/DgARP///4QCB/88ABJ////4YAAP/vwAF/////8QAAH//8AB//////wAAAD//yAAf//////AAAAP//4AAP+d////AAAAB//4AAA74b///+YAAAAf/+AAAcL7n///wAAAAA//8AAAeBfz///kAAAAAB//wAAATgb////yYAAAAAf/4AAAD8A////+EAAAAAAf/gAAAH/Y/////iAAAAAAB+kAAAA///7////AAAAAAAB8EAAAB///+////gAAAAAAAHAAAAAP//76H///AAAAAAAAHAwAAAf//9/j/f4AAAAAIAADyBAAAH///fwPj6AAAAAAAAAHwAAAAf//++AcHwQAAAAAAAAA8AAAA////cAcB4AAAAAAAAAACAAAAH///4ADAHAgAAAAAAAAAIuAAAf///8AMAIEAAAAAAAAAAH+AAA////wAAAAMAAAAAAAAAAP/gAAcf//gAAKDAAAAAAAAAAAP/gAAAP/+AAAGGAAAAAAAAAAAf/gAAAP/8AAAGe0AAAAAAAAAA//4AAAP/4AAADOhQAAAAAAAAA///AAAH/wAAABAA+AAAAAAAAA///gAAH/wAAABwAcAAAAAAAAA//+AAAf/AAAAABAoAAAAAAAAD//wAAB/8AAAAAAEAAAAAAAAAf/8AAAf/EAAAABZAAAAAAAAAD/+AAAP/mAAAAD8gAAAAAAAAD/8AAAf8YAAAAP/AAAAAAAAAP/gAAD/jAAAAP/4EAAAAAAAH/AAAB/jAAAAf/4AAAAAAAAf4AAAH8AAAAD//gAAAAAAAH+AAAB+AAAAB//gAAAAAAAP4AAADwAAAAH/8AAAAAAAD+AAAB4AAAAHD8AAAAAAAPwAAAAAAAAAAPAAAAAAAHwAAAAAAAAAAQAgAAAAA4AAAAAAAAAAAAgAAAADgAAAAAAAAABAQAAAABgAAAAAAAAAACAAAAAcAAAAAAAAAAAAAAABgAAAAAAAAAAAAAACAAAAAAAAAAAAAABAAAAAAAAAAAAAAAAAAAAAAAA==';
    const ZONES = 'Africa:Abidjan,5,-4|Accra,6,-0|Addis_Ababa,9,39|Algiers,37,3|Asmara,15,39|Bamako,13,-8|Bangui,4,19|Banjul,13,-17|Bissau,12,-16|Blantyre,-16,35|Brazzaville,-4,15|Bujumbura,-3,29|Cairo,30,31|Casablanca,34,-8|Ceuta,36,-5|Conakry,10,-14|Dakar,15,-17|Dar_es_Salaam,-7,39|Djibouti,12,43|Douala,4,10|El_Aaiun,27,-13|Freetown,9,-13|Gaborone,-25,26|Harare,-18,31|Johannesburg,-26,28|Juba,5,32|Kampala,0,32|Khartoum,16,33|Kigali,-2,30|Kinshasa,-4,15|Lagos,6,3|Libreville,0,9|Lome,6,1|Luanda,-9,13|Lubumbashi,-12,27|Lusaka,-15,28|Malabo,4,9|Maputo,-26,33|Maseru,-29,28|Mbabane,-26,31|Mogadishu,2,45|Monrovia,6,-11|Nairobi,-1,37|Ndjamena,12,15|Niamey,14,2|Nouakchott,18,-16|Ouagadougou,12,-2|Porto-Novo,6,3|Sao_Tome,0,7|Tripoli,33,13|Tunis,37,10|Windhoek,-23,17;America:Adak,52,-177|Anchorage,61,-150|Anguilla,18,-63|Antigua,17,-62|Araguaina,-7,-48|Argentina/Buenos_Aires,-35,-58|Argentina/Catamarca,-28,-66|Argentina/Cordoba,-31,-64|Argentina/Jujuy,-24,-65|Argentina/La_Rioja,-29,-67|Argentina/Mendoza,-33,-69|Argentina/Rio_Gallegos,-52,-69|Argentina/Salta,-25,-65|Argentina/San_Juan,-32,-69|Argentina/San_Luis,-33,-66|Argentina/Tucuman,-27,-65|Argentina/Ushuaia,-55,-68|Aruba,13,-70|Asuncion,-25,-58|Atikokan,49,-92|Bahia,-13,-39|Bahia_Banderas,21,-105|Barbados,13,-60|Belem,-1,-48|Belize,18,-88|Blanc-Sablon,51,-57|Boa_Vista,3,-61|Bogota,5,-74|Boise,44,-116|Cambridge_Bay,69,-105|Campo_Grande,-20,-55|Cancun,21,-87|Caracas,11,-67|Cayenne,5,-52|Cayman,19,-81|Chicago,42,-88|Chihuahua,29,-106|Ciudad_Juarez,32,-106|Costa_Rica,10,-84|Coyhaique,-46,-72|Creston,49,-117|Cuiaba,-16,-56|Curacao,12,-69|Danmarkshavn,77,-19|Dawson,64,-139|Dawson_Creek,56,-120|Denver,40,-105|Detroit,42,-83|Dominica,15,-61|Edmonton,54,-113|Eirunepe,-7,-70|El_Salvador,14,-89|Fort_Nelson,59,-123|Fortaleza,-4,-39|Glace_Bay,46,-60|Goose_Bay,53,-60|Grand_Turk,21,-71|Grenada,12,-62|Guadeloupe,16,-62|Guatemala,15,-91|Guayaquil,-2,-80|Guyana,7,-58|Halifax,45,-64|Havana,23,-82|Hermosillo,29,-111|Indiana/Indianapolis,40,-86|Indiana/Knox,41,-87|Indiana/Marengo,38,-86|Indiana/Petersburg,38,-87|Indiana/Tell_City,38,-87|Indiana/Vevay,39,-85|Indiana/Vincennes,39,-88|Indiana/Winamac,41,-87|Inuvik,68,-134|Iqaluit,64,-68|Jamaica,18,-77|Juneau,58,-134|Kentucky/Louisville,38,-86|Kentucky/Monticello,37,-85|Kralendijk,12,-68|La_Paz,-17,-68|Lima,-12,-77|Los_Angeles,34,-118|Lower_Princes,18,-63|Maceio,-10,-36|Managua,12,-86|Manaus,-3,-60|Marigot,18,-63|Martinique,15,-61|Matamoros,26,-98|Mazatlan,23,-106|Menominee,45,-88|Merida,21,-90|Metlakatla,55,-132|Mexico_City,19,-99|Miquelon,47,-56|Moncton,46,-65|Monterrey,26,-100|Montevideo,-35,-56|Montserrat,17,-62|Nassau,25,-77|New_York,41,-74|Nome,65,-165|Noronha,-4,-32|North_Dakota/Beulah,47,-102|North_Dakota/Center,47,-101|North_Dakota/New_Salem,47,-101|Nuuk,64,-52|Ojinaga,30,-104|Panama,9,-80|Paramaribo,6,-55|Phoenix,33,-112|Port-au-Prince,19,-72|Port_of_Spain,11,-62|Porto_Velho,-9,-64|Puerto_Rico,18,-66|Punta_Arenas,-53,-71|Rankin_Inlet,63,-92|Recife,-8,-35|Regina,50,-105|Resolute,75,-95|Rio_Branco,-10,-68|Santarem,-2,-55|Santiago,-33,-71|Santo_Domingo,18,-70|Sao_Paulo,-24,-47|Scoresbysund,70,-22|Sitka,57,-135|St_Barthelemy,18,-63|St_Johns,48,-53|St_Kitts,17,-63|St_Lucia,14,-61|St_Thomas,18,-65|St_Vincent,13,-61|Swift_Current,50,-108|Tegucigalpa,14,-87|Thule,77,-69|Tijuana,33,-117|Toronto,44,-79|Tortola,18,-65|Vancouver,49,-123|Whitehorse,61,-135|Winnipeg,50,-97|Yakutat,60,-140;Antarctica:Casey,-66,111|Davis,-69,78|DumontDUrville,-67,140|Macquarie,-55,159|Mawson,-68,63|McMurdo,-78,167|Palmer,-65,-64|Rothera,-68,-68|Syowa,-69,40|Troll,-72,3|Vostok,-78,107;Arctic:Longyearbyen,78,16;Asia:Aden,13,45|Almaty,43,77|Amman,32,36|Anadyr,65,177|Aqtau,45,50|Aqtobe,50,57|Ashgabat,38,58|Atyrau,47,52|Baghdad,33,44|Bahrain,26,51|Baku,40,50|Bangkok,14,101|Barnaul,53,84|Beirut,34,36|Bishkek,43,75|Brunei,5,115|Chita,52,113|Colombo,7,80|Damascus,34,36|Dhaka,24,90|Dili,-9,126|Dubai,25,55|Dushanbe,39,69|Famagusta,35,34|Gaza,32,34|Hebron,32,35|Ho_Chi_Minh,11,107|Hong_Kong,22,114|Hovd,48,92|Irkutsk,52,104|Jakarta,-6,107|Jayapura,-3,141|Jerusalem,32,35|Kabul,35,69|Kamchatka,53,159|Karachi,25,67|Kathmandu,28,85|Khandyga,63,136|Kolkata,23,88|Krasnoyarsk,56,93|Kuala_Lumpur,3,102|Kuching,2,110|Kuwait,29,48|Macau,22,114|Magadan,60,151|Makassar,-5,119|Manila,15,121|Muscat,24,59|Nicosia,35,33|Novokuznetsk,54,87|Novosibirsk,55,83|Omsk,55,73|Oral,51,51|Phnom_Penh,12,105|Pontianak,-0,109|Pyongyang,39,126|Qatar,25,52|Qostanay,53,64|Qyzylorda,45,65|Riyadh,25,47|Sakhalin,47,143|Samarkand,40,67|Seoul,38,127|Shanghai,31,121|Singapore,1,104|Srednekolymsk,67,154|Taipei,25,122|Tashkent,41,69|Tbilisi,42,45|Tehran,36,51|Thimphu,27,90|Tokyo,36,140|Tomsk,57,85|Ulaanbaatar,48,107|Urumqi,44,88|Ust-Nera,65,143|Vientiane,18,103|Vladivostok,43,132|Yakutsk,62,130|Yangon,17,96|Yekaterinburg,57,61|Yerevan,40,45;Atlantic:Azores,38,-26|Bermuda,32,-65|Canary,28,-15|Cape_Verde,15,-24|Faroe,62,-7|Madeira,33,-17|Reykjavik,64,-22|South_Georgia,-54,-37|St_Helena,-16,-6|Stanley,-52,-58;Australia:Adelaide,-35,139|Brisbane,-27,153|Broken_Hill,-32,141|Darwin,-12,131|Eucla,-32,129|Hobart,-43,147|Lindeman,-20,149|Lord_Howe,-32,159|Melbourne,-38,145|Perth,-32,116|Sydney,-34,151;Europe:Amsterdam,52,5|Andorra,43,2|Astrakhan,46,48|Athens,38,24|Belgrade,45,21|Berlin,53,13|Bratislava,48,17|Brussels,51,4|Bucharest,44,26|Budapest,48,19|Busingen,48,9|Chisinau,47,29|Copenhagen,56,13|Dublin,53,-6|Gibraltar,36,-5|Guernsey,49,-3|Helsinki,60,25|Isle_of_Man,54,-4|Istanbul,41,29|Jersey,49,-2|Kaliningrad,55,21|Kirov,59,50|Kyiv,50,31|Lisbon,39,-9|Ljubljana,46,15|London,52,-0|Luxembourg,50,6|Madrid,40,-4|Malta,36,15|Mariehamn,60,20|Minsk,54,28|Monaco,44,7|Moscow,56,38|Oslo,60,11|Paris,49,2|Podgorica,42,19|Prague,50,14|Riga,57,24|Rome,42,12|Samara,53,50|San_Marino,44,12|Sarajevo,44,18|Saratov,52,46|Simferopol,45,34|Skopje,42,21|Sofia,43,23|Stockholm,59,18|Tallinn,59,25|Tirane,41,20|Ulyanovsk,54,48|Vaduz,47,10|Vatican,42,12|Vienna,48,16|Vilnius,55,25|Volgograd,49,44|Warsaw,52,21|Zagreb,46,16|Zurich,47,9;Indian:Antananarivo,-19,48|Chagos,-7,72|Christmas,-10,106|Cocos,-12,97|Comoro,-12,43|Kerguelen,-49,70|Mahe,-5,55|Maldives,4,74|Mauritius,-20,58|Mayotte,-13,45|Reunion,-21,55;Pacific:Apia,-14,-172|Auckland,-37,175|Bougainville,-6,156|Chatham,-44,-177|Chuuk,7,152|Easter,-27,-109|Efate,-18,168|Fakaofo,-9,-171|Fiji,-18,178|Funafuti,-9,179|Galapagos,-1,-90|Gambier,-23,-135|Guadalcanal,-10,160|Guam,13,145|Honolulu,21,-158|Kanton,-3,-172|Kiritimati,2,-157|Kosrae,5,163|Kwajalein,9,167|Majuro,7,171|Marquesas,-9,-140|Midway,28,-177|Nauru,-1,167|Niue,-19,-170|Norfolk,-29,168|Noumea,-22,166|Pago_Pago,-14,-171|Palau,7,134|Pitcairn,-25,-130|Pohnpei,7,158|Port_Moresby,-10,147|Rarotonga,-21,-160|Saipan,15,146|Tahiti,-18,-150|Tarawa,1,173|Tongatapu,-21,-175|Wake,19,167|Wallis,-13,-176';
    const box = $('.gl');
    if (box) {
        const vec = (la, lo) => [Math.cos(la * rad) * Math.sin(lo * rad), Math.sin(la * rad), Math.cos(la * rad) * Math.cos(lo * rad)];
        const dot = (a, b) => a[0] * b[0] + a[1] * b[1] + a[2] * b[2];
        const slerp = (a, b, t) => { const w = Math.acos(Math.max(-1, Math.min(1, dot(a, b)))); if (w < 1e-4) return a; const p = Math.sin((1 - t) * w) / Math.sin(w), q = Math.sin(t * w) / Math.sin(w); return a.map((v, i) => v * p + b[i] * q); };

        const dots = [], bytes = atob(LAND);
        for (let la = 82, n = 0; la >= -58; la -= 2.4) { const c = Math.max(6, Math.round(150 * Math.cos(la * rad))); for (let i = 0; i < c; i++, n++) if (bytes.charCodeAt(n >> 3) & (128 >> (n & 7))) dots.push(vec(la, -180 + (i + 0.5) * 360 / c)); }

        // Where the sun stands above the earth at this moment.
        const sunNow = () => { const d = new Date(), day = (Date.UTC(d.getUTCFullYear(), d.getUTCMonth(), d.getUTCDate()) - Date.UTC(d.getUTCFullYear(), 0, 0)) / 864e5, b = 2 * Math.PI * (day - 81) / 365, eq = 9.87 * Math.sin(2 * b) - 7.53 * Math.cos(b) - 1.5 * Math.sin(b); return vec(23.44 * Math.sin(b), -15 * (d.getUTCHours() + d.getUTCMinutes() / 60 + eq / 60 - 12)); };
        const offset = (z) => { const p = Object.fromEntries(new Intl.DateTimeFormat('en-US', { timeZone: z, year: 'numeric', month: 'numeric', day: 'numeric', hour: 'numeric', minute: 'numeric', hourCycle: 'h23' }).formatToParts(new Date()).map((x) => [x.type, +x.value])); return Math.round((Date.UTC(p.year, p.month - 1, p.day, p.hour, p.minute) - Date.now()) / 9e5) / 4; };
        const spot = (z) => { const [a, ...r] = z.split('/'), g = ZONES.split(';').find((x) => x.startsWith(`${a}:`)), hit = g && g.slice(a.length + 1).split('|').map((x) => x.split(',')).find((x) => x[0] === r.join('/')); return hit ? vec(+hit[1], +hit[2]) : vec(22, offset(z) * 15); };
        const place = (z) => z.split('/').pop().replace(/_/g, ' ');

        const HOME = 'Asia/Karachi', own = Intl.DateTimeFormat().resolvedOptions().timeZone || 'UTC', me = vec(31.5, 74), near = Math.acos(Math.min(1, dot(spot(own), me))) < 0.3;
        const chips = $$('.gl-chips button', box), tour = near ? chips.map((b) => b.dataset.z) : [];
        let zone = near ? tour[0] : own, you = spot(zone), sun = sunNow(), touched = false;
        if (own !== HOME && !chips.some((b) => b.dataset.z === own)) { const b = document.createElement('button'); b.type = 'button'; b.dataset.z = own; b.textContent = place(own); chips[0].before(b); chips.unshift(b); }

        const pinYou = $('.gl-pin.you', box), pinMe = $('.gl-pin.me', box);
        const time = (z) => new Intl.DateTimeFormat('en-US', { timeZone: z, hour: 'numeric', minute: '2-digit' }).format();
        const words = () => {
            sun = sunNow();
            [['you', zone, you], ['me', HOME, me]].forEach(([k, z, v]) => {
                const card = $(`.gl-at.${k}`, box), day = dot(v, sun) > -0.014;
                window.flap($('.fl', card), time(z)); card.classList.toggle('night', !day);
                $('small', card).textContent = `${new Intl.DateTimeFormat('en-US', { timeZone: z, weekday: 'long' }).format()}, ${day ? 'daylight' : 'night'}`;
            });
            $('.gl-at.you p', box).textContent = zone === own ? `Your time, ${place(zone)}` : place(zone);
            $('b', pinYou).textContent = zone === own ? 'You' : place(zone);
            const d = offset(HOME) - offset(zone), h = Math.floor(Math.abs(d)), m = (Math.abs(d) % 1) * 60, gap = [h && `${h} hour${h > 1 ? 's' : ''}`, m && `${m} minutes`].filter(Boolean).join(' ');
            $('.gl-gap', box).textContent = d ? `My clock is ${gap} ${d > 0 ? 'ahead of' : 'behind'} ${zone === own ? 'yours' : place(zone)}.` : 'We share the same time.';
            chips.forEach((b) => b.setAttribute('aria-pressed', b.dataset.z === zone));
            next();
        };
        const next = () => {
            const ts = window.deskBook?.next(), el = $('.gl-next', box);
            el.hidden = !ts;
            if (!ts) return;
            const mins = Math.max(1, Math.round(ts / 60 - Date.now() / 6e4)), d = Math.floor(mins / 1440), h = Math.floor(mins / 60) % 24, m = mins % 60;
            $('b', el).textContent = window.deskBook.name(ts);
            $('small', el).textContent = `Your time. Starts in ${[d && `${d} day${d > 1 ? 's' : ''}`, h && `${h} hour${h > 1 ? 's' : ''}`, !d && m && `${m} min`].filter(Boolean).join(' ')}`;
        };
        $('.gl-next button', box).addEventListener('click', () => window.deskBook.take(window.deskBook.next()));

        // The camera looks at the middle between both places and swings slowly.
        const [skin, cv] = $$('canvas', box), g = cv.getContext('2d'), ball = $('.gl-ball', box);
        const middle = () => { const v = slerp(you, me, 0.5); return [Math.atan2(v[0], v[2]) / rad, Math.max(-12, Math.min(34, Math.asin(v[1]) / rad * 0.7))]; };
        let [lo, la] = middle(), size = 0, R = 0, pull = 0, pullV = 0, hold = null, from = you, move = 1;
        const go = (z) => { if (z === zone) return; from = slerp(from, you, move); zone = z; you = spot(z); move = 0; words(); if (still) { move = 1; [lo, la] = middle(); draw(0); } };
        chips.forEach((b) => b.addEventListener('click', () => { touched = true; go(b.dataset.z); }));

        const fit = () => { size = ball.clientWidth; const d = Math.min(devicePixelRatio || 1, 1.5); cv.width = cv.height = size * d; g.setTransform(d, 0, 0, d, 0, 0); planet?.fit(Math.round(size * d)); R = size * 0.4; };
        const TONE = ['#8f3b3f', '#b0603f', '#d39550', '#f0c27a', '#ffe6ae'];
        // The graphics card draws the ball: the light of the sun for every point, then the land as dots.
        const planet = (() => {
            const w = skin.getContext('webgl', { alpha: true, antialias: false, premultipliedAlpha: true, powerPreference: 'low-power' });
            if (!w) return null;
            const make = (vs, fs) => {
                const p = w.createProgram();
                [[w.VERTEX_SHADER, vs], [w.FRAGMENT_SHADER, `precision mediump float;${fs}`]].forEach(([t, code]) => { const x = w.createShader(t); w.shaderSource(x, code); w.compileShader(x); w.attachShader(p, x); });
                w.linkProgram(p);
                return w.getProgramParameter(p, w.LINK_STATUS) ? p : null;
            };
            const orb = make('attribute vec2 a;varying vec2 v;void main(){v=a*1.25;gl_Position=vec4(a,0.,1.);}', `varying vec2 v;uniform vec3 sun;
                void main(){float q=dot(v,v),e=sqrt(q);if(q>1.){float h=1.-smoothstep(1.,1.2,e);gl_FragColor=vec4(.93,.71,.38,1.)*h*h*.5*smoothstep(1.,1.006,e);return;}
                vec3 n=vec3(v,sqrt(1.-q));float d=dot(n,sun),day=smoothstep(-.16,.2,d);
                vec3 c=mix(vec3(.11,.0,.04),mix(vec3(.38,.035,.13),vec3(.66,.1,.25),smoothstep(0.,1.,d)),day);
                c+=vec3(.75,.3,.12)*smoothstep(.2,0.,abs(d-.02))*.2;
                c+=vec3(1.,.82,.72)*pow(max(0.,dot(n,normalize(vec3(-.45,.6,.75)))),14.)*.38;
                c=mix(c,vec3(.95,.76,.47),pow(1.-n.z,4.)*.75);
                gl_FragColor=vec4(c,1.)*(1.-smoothstep(.994,1.,e))+vec4(.95,.77,.48,1.)*smoothstep(.994,1.,e);}`);
            const land = make(`attribute vec3 p;uniform vec4 r;uniform vec3 sun;uniform float px;varying vec4 c;
                void main(){float x=p.x*r.x-p.z*r.y,z=p.x*r.y+p.z*r.x;vec3 n=vec3(x,p.y*r.z-z*r.w,p.y*r.w+z*r.z);
                float d=dot(n,sun),l=smoothstep(-.18,.55,d);
                vec3 k=mix(vec3(.55,.24,.22),mix(vec3(.86,.6,.31),vec3(1.,.92,.72),smoothstep(.35,1.,l)),smoothstep(0.,.5,l));
                c=vec4(k,smoothstep(.0,.14,n.z));gl_PointSize=n.z>0.?px*(.0165+.0185*n.z):0.;gl_Position=n.z>0.?vec4(n.xy*.8,0.,1.):vec4(2.,2.,0.,1.);}`,
                'varying vec4 c;void main(){float a=c.a*(1.-smoothstep(.4,.5,length(gl_PointCoord-.5)));gl_FragColor=vec4(c.rgb*a,a);}');
            if (!orb || !land) return null;
            const buf = (data) => { const b = w.createBuffer(); w.bindBuffer(w.ARRAY_BUFFER, b); w.bufferData(w.ARRAY_BUFFER, new Float32Array(data), w.STATIC_DRAW); return b; };
            const quad = buf([-1, -1, 1, -1, -1, 1, 1, 1]), points = buf(dots.flat()), u = (p, n) => w.getUniformLocation(p, n);
            const at = { q: w.getAttribLocation(orb, 'a'), p: w.getAttribLocation(land, 'p'), s1: u(orb, 'sun'), s2: u(land, 'sun'), r: u(land, 'r'), px: u(land, 'px') };
            w.enable(w.BLEND); w.blendFunc(w.ONE, w.ONE_MINUS_SRC_ALPHA);
            const use = (p, b, a, n) => { w.useProgram(p); w.bindBuffer(w.ARRAY_BUFFER, b); w.enableVertexAttribArray(a); w.vertexAttribPointer(a, n, w.FLOAT, false, 0, 0); };
            return {
                fit: (n) => { skin.width = skin.height = n; w.viewport(0, 0, n, n); },
                draw: (s, ca, sa, cb, sb) => {
                    w.clearColor(0, 0, 0, 0); w.clear(w.COLOR_BUFFER_BIT);
                    use(orb, quad, at.q, 2); w.uniform3fv(at.s1, s); w.drawArrays(w.TRIANGLE_STRIP, 0, 4);
                    use(land, points, at.p, 3); w.uniform3fv(at.s2, s); w.uniform4f(at.r, ca, sa, cb, sb); w.uniform1f(at.px, skin.width * 0.4); w.drawArrays(w.POINTS, 0, dots.length);
                },
            };
        })();
        ball.classList.toggle('flat', !planet);

        // Without a graphics card: the dots are stamped from small ready pictures, that is much lighter than drawing 1,800 circles.
        const stamp = document.createElement('canvas'), CELL = 24; stamp.width = CELL * 5; stamp.height = CELL;
        TONE.forEach((tone, i) => { const q = stamp.getContext('2d'); q.fillStyle = tone; q.beginPath(); q.arc(CELL * (i + 0.5), CELL / 2, CELL / 2 - 1, 0, 6.2832); q.fill(); });
        const draw = (t) => {
            const c = size / 2, a = (lo + pull) * rad, b = la * rad, ca = Math.cos(a), sa = Math.sin(a), cb = Math.cos(b), sb = Math.sin(b);
            const see = (v) => { const x = v[0] * ca - v[2] * sa, z = v[0] * sa + v[2] * ca; return [x, v[1] * cb - z * sb, v[1] * sb + z * cb]; };
            const X = (p) => c + p[0] * R, Y = (p) => c - p[1] * R;
            g.clearRect(0, 0, size, size);
            if (planet) planet.draw(see(sun), ca, sa, cb, sb); else {
            g.save(); g.beginPath(); g.arc(c, c, R, 0, 6.2832); g.clip();
            // The night side: everything behind the line where the sun sets, in soft steps.
            const s = see(sun), L = Math.hypot(s[0], s[1]) || 1, ux = [-s[1] / L, s[0] / L, 0], uy = [s[1] * ux[2] - s[2] * ux[1], s[2] * ux[0] - s[0] * ux[2], s[0] * ux[1] - s[1] * ux[0]], way = uy[2] > 0 ? 1 : -1;
            g.fillStyle = 'rgba(24,0,9,.2)';
            for (const d of [0.1, 0.03, -0.05, -0.14]) {
                const k = Math.sqrt(1 - d * d); g.beginPath();
                for (let i = -4; i <= 40; i++) { const w = i / 36 * Math.PI, x = s[0] * d + (ux[0] * Math.cos(w) + uy[0] * Math.sin(w) * way) * k, y = s[1] * d + (ux[1] * Math.cos(w) + uy[1] * Math.sin(w) * way) * k; g.lineTo(c + x * R, c - y * R); }
                const ex = -s[0] / L * 3 * R, ey = s[1] / L * 3 * R; g.lineTo(c - ux[0] * R + ex, c + ux[1] * R + ey); g.lineTo(c + ux[0] * R + ex, c - ux[1] * R + ey); g.fill();
            }
            // The land, five tones from night to noon.
            for (const v of dots) {
                const z = v[0] * sa + v[2] * ca, d3 = v[1] * sb + z * cb;
                if (d3 < 0.04) continue;
                const light = Math.max(0, Math.min(4, Math.round(dot(v, sun) * 5 + 1.4))), r = R * (0.0082 + 0.009 * d3);
                g.drawImage(stamp, light * CELL, 0, CELL, CELL, c + (v[0] * ca - v[2] * sa) * R - r, c - (v[1] * cb - z * sb) * R - r, r * 2, r * 2);
            }
            g.restore();
            }

            // The line between us and the light that runs on it, once there and once back.
            const at = move < 1 ? slerp(from, you, 1 - (1 - move) ** 3) : you, far = Math.acos(Math.max(-1, Math.min(1, dot(at, me)))), up = 0.06 + 0.3 * Math.min(1, far / 1.6);
            const on = (k) => { const h = 1 + up * Math.sin(Math.PI * k), p = see(slerp(at, me, k)); return [p[0] * h, p[1] * h, p[2] * h]; };
            const open = (p) => p[2] > 0 || Math.hypot(p[0], p[1]) > 1;
            const N = 60, run = (t % 5200) / 2600, back = run > 1, head = (back ? 2 - run : run) * 1.25 - 0.1, trail = new Path2D(), hot = [];
            let old = on(0);
            for (let i = 1; i <= N; i++) {
                const p = on(i / N), tail = back ? i / N - head : head - i / N;
                if (open(p) && open(old)) {
                    trail.moveTo(X(old), Y(old)); trail.lineTo(X(p), Y(p));
                    if (!still && tail > 0 && tail < 0.24) hot.push([old, p, 1 - tail / 0.24]);
                }
                old = p;
            }
            g.lineCap = 'round';
            g.strokeStyle = 'rgba(90,20,20,.22)'; g.lineWidth = 5; g.stroke(trail);
            g.strokeStyle = '#ffdc9c'; g.lineWidth = 2; g.stroke(trail);
            hot.forEach(([a, b, k]) => { g.strokeStyle = `rgba(255,250,232,${0.3 + 0.7 * k})`; g.lineWidth = 2 + k * 4; g.beginPath(); g.moveTo(X(a), Y(a)); g.lineTo(X(b), Y(b)); g.stroke(); });
            [[pinYou, at], [pinMe, me]].forEach(([el, v]) => {
                const p = see(v), wave = still ? 0.4 : (t / 1500 + (el === pinMe ? 0.5 : 0)) % 1;
                if (p[2] > 0) { g.strokeStyle = `rgba(255,226,160,${1 - wave})`; g.lineWidth = 2; g.beginPath(); g.ellipse(X(p), Y(p), R * (0.02 + 0.09 * wave), R * (0.02 + 0.09 * wave) * (0.5 + 0.5 * p[2]), 0, 0, 6.2832); g.stroke(); g.fillStyle = '#fff3cf'; g.beginPath(); g.arc(X(p), Y(p), R * 0.02, 0, 6.2832); g.fill(); }
                el.style.transform = `translate(${X(p).toFixed(1)}px,${Y(p).toFixed(1)}px)`; el.style.opacity = p[2] > 0.05 ? 1 : 0;
            });
        };
        const refit = () => { fit(); draw(0); };
        new ResizeObserver(refit).observe(ball);
        words(); setInterval(words, 20000);
        document.addEventListener('desk', () => next());

        if (!still) {
            let live = false, last = 0, changed = performance.now();
            const loop = (t) => {
                if (!live) return;
                requestAnimationFrame(loop);
                const dt = Math.min(50, t - last); last = t;
                if (move < 1) move = Math.min(1, move + dt / 1500);
                if (tour.length && !touched && t - changed > 5200) { changed = t; go(tour[(tour.indexOf(zone) + 1) % tour.length]); }
                const [wl, wb] = middle(), dl = ((wl + Math.sin(t / 5200) * 9 - lo + 540) % 360) - 180, k = 1 - Math.exp(-dt / 620);
                lo += dl * k; la += (wb - la) * k;
                if (!hold) { pull += pullV * dt; pullV *= Math.exp(-dt / 500); if (Math.abs(pullV) < 0.004) pull *= Math.exp(-dt / 1500); }
                draw(t);
            };
            new IntersectionObserver(([e]) => { if (e.isIntersecting && !live) { live = true; last = performance.now(); requestAnimationFrame(loop); } else if (!e.isIntersecting) live = false; }, { rootMargin: '60px' }).observe(ball);
            cv.addEventListener('pointerdown', (e) => { hold = [e.clientX, pull, e.timeStamp, pull]; cv.setPointerCapture(e.pointerId); });
            cv.addEventListener('pointermove', (e) => { if (!hold) return; const was = pull; pull = hold[1] - (e.clientX - hold[0]) / R * 57; pullV = (pull - was) / Math.max(8, e.timeStamp - hold[2]); hold[2] = e.timeStamp; });
            const drop = () => { hold = null; }; cv.addEventListener('pointerup', drop); cv.addEventListener('pointercancel', drop);
        }
    }

    /* ════════ The laptop ════════ */
    const room = $('.lc-room');
    if (!room) return;
    const mac = $('.lc-mac', room), steps = $$('.lc-steps button'), line = $('.lc-cap p', room), who = $('.lc-cap b', room), clock = $('.lc-time', room), LAST = [5600, 6800, 6200, 7600];
    let at = -1, began = 0, seconds = 0, live = false, word = 0;
    const talk = (text) => {
        clearInterval(word);
        if (still) { line.textContent = text; return; }
        const w = text.split(' '); let i = 0; line.textContent = '';
        word = setInterval(() => { if (i >= w.length) return clearInterval(word); const s = document.createElement('span'); s.textContent = `${w[i++]} `; line.append(s); }, 190);
    };
    const show = (i) => {
        at = i; began = performance.now();
        mac.dataset.at = i;
        steps.forEach((b, n) => { b.setAttribute('aria-pressed', n === i); b.parentElement.classList.toggle('past', n < i); });
        if (i === 1 || i === 2) { who.textContent = i === 1 ? 'You' : 'Ahsan'; talk(line.dataset[i === 1 ? 'you' : 'me']); }
        seconds = [0, 192, 748, 1525][i]; tick();
    };
    const tick = () => { clock.textContent = `${String(Math.floor(seconds / 60)).padStart(2, '0')}:${String(seconds % 60).padStart(2, '0')}`; };
    steps.forEach((b, i) => b.addEventListener('click', () => { mac.classList.add('open'); show(i); }));
    if (still) { mac.classList.add('open'); show(3); return; }
    setInterval(() => { if (live && at > 0) { seconds++; tick(); } }, 1000);
    const play = (t) => {
        if (!live) return;
        requestAnimationFrame(play);
        if (at < 0) return;
        const p = (t - began) / LAST[at];
        steps[at].style.setProperty('--p', Math.min(1, Math.max(0, p)).toFixed(3));
        if (p >= 1) show((at + 1) % 4);
    };
    let left = 0;
    new IntersectionObserver(([e]) => {
        if (e.isIntersecting && !live) {
            live = true; began += left ? performance.now() - left : 0;
            if (at < 0) { mac.classList.add('open'); setTimeout(() => { if (at < 0) show(0); }, 1500); }
            requestAnimationFrame(play);
        } else if (!e.isIntersecting && live) { live = false; left = performance.now(); }
    }, { threshold: 0.35 }).observe(room);
    if (mouse) $('.lc').addEventListener('pointermove', (e) => { mac.style.setProperty('--my', `${(e.clientX / innerWidth - 0.5) * 16}deg`); mac.style.setProperty('--mx', `${(0.5 - e.clientY / innerHeight) * 7}deg`); }, { passive: true });
})();
