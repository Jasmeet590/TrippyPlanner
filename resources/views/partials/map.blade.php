@php
$locations = [
    ['North Bali','Quiet beaches, dolphins at dawn and hidden waterfalls away from the crowds.',['Dolphin watching','Waterfalls','Snorkelling','Black-sand beaches'],'linear-gradient(160deg,#54C7C0,#183D35)'],
    ['West Bali','Wild national park, empty coastline and diving around Menjangan Island.',['Hiking','Diving','Wildlife','Quiet beaches'],'linear-gradient(160deg,#2F5D50,#183D35)'],
    ['Central Bali','Ubud’s rice terraces, temples, art, spas and jungle swings.',['Rice terraces','Temples','Swings','Spa','Cooking class'],'linear-gradient(160deg,#2F5D50,#8fb06a)'],
    ['East Bali','Volcano sunrises, hot springs, Besakih temple and quiet rice valleys.',['Sunrise trek','Hot springs','Temples','Rice valleys'],'linear-gradient(160deg,#183D35,#F29A65)'],
    ['South Bali','Beach clubs, surf breaks, nightlife and clifftop sunsets.',['Beach clubs','Surf','Nightlife','Kecak dance','Shopping'],'linear-gradient(160deg,#F29A65,#7a2f6b)'],
    ['Nusa Dua','Calm lagoons, resort stays, water sports and seafood dinners.',['Water sports','Resorts','Spa','Seafood dinner'],'linear-gradient(160deg,#54C7C0,#2F5D50)'],
    ['Nusa Penida','Dramatic cliffs, manta rays and the island’s famous viewpoints.',['Island hopping','Snorkelling','Viewpoints','Manta rays'],'linear-gradient(160deg,#54C7C0,#183D35)'],
];
$regions = [
    [0,684,201,128,32,false], [0,548,137,120,120,true], [1,190,368,130,32,false], [1,83,265,110,110,true],
    [2,708,393,148,32,false], [2,579,313,114,114,true], [3,1050,339,124,32,false], [3,1202,192,140,140,true],
    [4,597,555,134,32,false], [4,415,554,136,136,true], [5,928,717,114,32,false], [6,1305,801,154,32,false], [6,1322,650,140,140,true],
];
$places = [
    [0,705,236,134,24,'Lovina Beach','Black-sand beach known for sunrise dolphin trips and calm snorkelling.'], [0,705,259,148,24,'Sekumpul Waterfall','A cluster of tall jungle waterfalls reached by a short trek.'], [0,705,283,62,24,'Banjar','Hot springs, a hilltop monastery and slow village life.'],
    [1,213,405,81,24,'West Bali coast','Quiet beaches and the launch point for Menjangan Island snorkelling.'], [1,213,429,109,24,'National Park','West Bali National Park: forest trails, birdlife and mangroves.'],
    [2,731,430,53,24,'Ubud','Art, yoga, cafés and the cultural heart of the island.'], [2,731,454,111,24,'Monkey Forest','A sacred forest sanctuary of temples and long-tailed macaques.'], [2,731,478,192,24,'Tegallalang Rice Terraces','Layered green terraces and jungle swings just north of Ubud.'],
    [3,1075,376,103,24,'Mount Batur','A pre-dawn volcano hike with sunrise above the clouds.'], [3,1075,400,90,24,'Lake Batur','A crater lake beside the volcano, with hot springs on its shore.'], [3,1075,425,123,24,'Besakih Temple','Bali’s largest and holiest temple, high on the slopes of Mount Agung.'], [3,1075,449,76,24,'Sidemen','A quiet valley of rice fields and weaving villages.'],
    [4,620,593,68,24,'Canggu','Surf, cafés and sunset beach clubs.'], [4,620,616,83,24,'Seminyak','Stylish dining, boutiques and beach lounges.'], [4,620,640,48,24,'Kuta','Classic beach energy, lively nights and surf lessons.'], [4,620,664,73,24,'Uluwatu','Clifftop temple, surf breaks and Kecak dance at sunset.'],
    [5,950,752,81,24,'Nusa Dua','Calm lagoons, polished resorts and water sports.'], [5,950,775,85,24,'Jimbaran','Seafood dinners on the sand at sunset.'], [5,950,798,58,24,'Sanur','Easygoing beach town with sunrise views and cycling paths.'],
    [6,1329,838,127,24,'Kelingking Beach','Penida’s dramatic T-Rex-shaped cliff viewpoint.'], [6,1329,861,119,24,'Diamond Beach','White sand below sheer cliffs, reached by a cliffside staircase.'],
];
@endphp
<div class="map rv"><div class="isl"><div class="mp"><img src="{{ asset('images/bali-map.jpg') }}" width="1536" height="1024" alt="Illustrated map of Bali: North, West, Central, East and South Bali, Nusa Dua and Nusa Penida">
@foreach($regions as $hotspot)<button class="rg hs{{ $hotspot[5] ? ' c' : '' }}{{ $hotspot[0] === 0 ? ' on' : '' }}" data-i="{{ $hotspot[0] }}" data-title="{{ $locations[$hotspot[0]][0] }}" data-description="{{ $locations[$hotspot[0]][1] }}" data-gradient="{{ $locations[$hotspot[0]][3] }}" data-chips="{{ json_encode($locations[$hotspot[0]][2]) }}" aria-label="{{ $locations[$hotspot[0]][0] }}" style="left:{{ number_format($hotspot[1]/15.36,2) }}%;top:{{ number_format($hotspot[2]/10.24,2) }}%;width:{{ number_format($hotspot[3]/15.36,2) }}%;height:{{ number_format($hotspot[4]/10.24,2) }}%"></button>@endforeach
@foreach($places as $place)<button class="hs ln" data-i="{{ $place[0] }}" data-title="{{ $place[5] }}" data-description="{{ $place[6] }}" data-gradient="{{ $locations[$place[0]][3] }}" data-chips="{{ json_encode($locations[$place[0]][2]) }}" aria-label="{{ $place[5] }}" style="left:{{ number_format($place[1]/15.36,2) }}%;top:{{ number_format($place[2]/10.24,2) }}%;width:{{ number_format($place[3]/15.36,2) }}%;height:{{ number_format($place[4]/10.24,2) }}%"></button>@endforeach
</div></div><div class="dpanel" id="dp"><div class="eye" id="dp-region"></div><h2 id="dp-title"></h2><p id="dp-description"></p><div id="dp-chips"></div><p id="dp-actions" hidden><a class="btn" id="dp-ask" target="_blank" rel="noopener">Ask about this</a> <a class="btn o" href="{{ route('plan') }}">Build my trip</a></p></div></div>
