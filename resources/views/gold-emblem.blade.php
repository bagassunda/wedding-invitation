@php
    $metal = 'metal-'.$design.'-'.$placement;
@endphp
<svg class="gold-emblem" data-emblem="{{ $design }}" viewBox="-120 -60 240 120" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    <defs>
        <linearGradient id="{{ $metal }}" x1="0" y1="1" x2="1" y2="0">
            <stop stop-color="currentColor" stop-opacity=".35"/>
            <stop offset=".34" stop-color="currentColor"/>
            <stop offset=".48" stop-color="#fff6cb"/>
            <stop offset=".65" stop-color="currentColor"/>
            <stop offset="1" stop-color="currentColor" stop-opacity=".45"/>
        </linearGradient>
    </defs>
    @switch($design)
        @case('sogan')
            <g class="batik-wheel">
                @for($i=0; $i<12; $i++)
                    <g transform="rotate({{ $i*30 }})">
                        <path d="M0-55Q14-39 0-23Q-14-39 0-55ZM0-48Q6-39 0-31Q-6-39 0-48Z" fill="url(#{{ $metal }})" fill-rule="evenodd"/>
                        <circle cy="-39" r="1.45" fill="currentColor"/>
                    </g>
                @endfor
            </g>
            <g class="batik-core">
                @foreach([0,90,180,270] as $angle)
                    <path transform="rotate({{ $angle }})" d="M0 0Q-2 20 16 16Q20-2 0 0ZM4 4L12 12" fill="currentColor" fill-opacity=".32"/>
                @endforeach
            </g>
            @break
        @case('burgundy')
            @foreach([0,1,2] as $layer)
                <g transform="scale({{ 1-$layer*.29 }}) rotate({{ $layer*32 }})">
                    @for($i=0; $i<7; $i++)
                        <g transform="rotate({{ $i*360/7 }})">
                            <path class="silk-petal" style="--delay:{{ -$layer*.6-$i*.14 }}s" d="M0 0C-7-14-43-45-9-51Q4-45 14-49C36-27 9-27 0 0Z" fill="#661e32"/>
                            <path class="silk-petal" style="--delay:{{ -$layer*.6-$i*.14 }}s" d="M0 0Q-26-28-9-51Q-3-28 0 0" fill="url(#{{ $metal }})" fill-opacity=".45" stroke="none"/>
                        </g>
                    @endfor
                </g>
            @endforeach
            <circle r="6" fill="url(#{{ $metal }})"/>
            @break
        @case('emerald')
            @foreach([-1,1] as $sign)
                <g transform="scale({{ $sign }} 1)">
                    <g class="laurel">
                        <path d="M-6 49Q77 30 34-46" stroke-width="1.6"/>
                        @foreach([[16,40,25],[29,30,2],[39,15,-12],[44,-3,-33],[42,-21,-48]] as [$x,$y,$angle])
                            <g transform="translate({{ $x }} {{ $y }}) rotate({{ $angle }})">
                                <path d="M0 0Q3-15 24-20Q22-4 0 0ZM0 0Q-20-6-17-24Q-4-19 0 0Z" fill="url(#{{ $metal }})" fill-opacity=".7"/>
                                <path d="M-11-16 0 0 18-15"/>
                            </g>
                        @endforeach
                    </g>
                </g>
            @endforeach
            <path class="cut-stone" d="M0-34 20-8 0 27-20-8ZM0-34V27M-20-8H20L0 6-20-8" fill="#0d7456" fill-opacity=".54"/>
            @break
        @case('midnight')
            <g class="clock-ring">
                <circle r="49"/><circle r="44" stroke-dasharray="1 4"/>
                @for($i=0; $i<24; $i++)
                    <path transform="rotate({{ $i*15 }})" d="M0-49V{{ $i%3 ? -52 : -57 }}"/>
                @endfor
            </g>
            <g class="north-star" fill="url(#{{ $metal }})">
                @for($i=0; $i<8; $i++)
                    <path transform="rotate({{ $i*45 }})" d="M0 0-6-6 0 {{ $i%2 ? -23 : -41 }} 6-6ZM0 0V-20"/>
                @endfor
            </g>
            <circle r="5" fill="#12243f"/>
            @break
        @case('purnama')
            <circle r="49" stroke-dasharray="1 5" class="clock-ring"/>
            <path class="lunar-disc" d="M14-38A41 41 0 1 0 38 16A36 36 0 0 1 14-38Z" fill="url(#{{ $metal }})"/>
            <g transform="rotate(-26)">
                <ellipse rx="74" ry="19" opacity=".55"/>
                <g class="satellite"><circle r="4" fill="#fff6cf"/><circle r="8" opacity=".3"/></g>
            </g>
            <path class="flare" d="M16-28 18-14 30-12 18-10 16 4 14-10 2-12 14-14Z" fill="currentColor"/>
            @break
        @case('tenun')
            @foreach([-2,-1,0,1,2] as $i)
                <g transform="translate({{ $i*43 }} 0) scale({{ 1-abs($i)*.21 }})">
                    <g class="woven-diamond" style="--delay:{{ -$i*.58 }}s">
                        <path d="M0-50H6V-40H12V-30H18V-20H24V-10H30V10H24V20H18V30H12V40H6V50H-6V40H-12V30H-18V20H-24V10H-30V-10H-24V-20H-18V-30H-12V-40H-6V-50Z" fill="#792f21"/>
                        <path d="M0-38 24 0 0 38-24 0ZM0-26 16 0 0 26-16 0ZM0-13 8 0 0 13-8 0Z" fill="url(#{{ $metal }})" fill-rule="evenodd"/>
                    </g>
                </g>
            @endforeach
            @break
        @case('senja')
            <g class="rising-disc">
                <path d="M-36 8A36 36 0 0 1 36 8Z" fill="url(#{{ $metal }})"/>
                @for($i=-9; $i<=9; $i++)
                    <path transform="rotate({{ $i*9 }} 0 8)" d="M0-34V{{ $i%2 ? -43 : -52 }}"/>
                @endfor
            </g>
            @for($i=0;$i<7;$i++)
                <path class="dusk-wave" style="--delay:{{ -$i*.65 }}s" transform="translate(0 {{ 12+$i*5 }})" d="M-56 0Q-40-4-23 0T10 0T55 0" stroke-width="1.6"/>
            @endfor
            @break
        @case('onyx')
            <g class="prism">
                @for($i=0;$i<8;$i++)
                    <g transform="rotate({{ $i*45 }})">
                        <path class="prism-face" style="--delay:{{ -$i*.5 }}s" d="M0-54 26-26 0-21-26-26Z" fill="url(#{{ $metal }})"/>
                        <path d="M0-54V-21L15-15 0 0Z"/>
                    </g>
                @endfor
            </g>
            <circle r="56" stroke-dasharray="70 18" class="clock-ring"/>
            @break
        @case('teratai')
            @foreach([-1, 1] as $side)
                <g transform="scale({{ $side }} 1)">
                    @for($i=0;$i<4;$i++)
                        <g transform="rotate({{ $i*24 }} 0 21)">
                            <path class="lotus-petal" style="--delay:{{ -$i*.45 }}s" d="M0 21Q-37-5 0-51Q37-5 0 21ZM0 12V-38" fill="url(#{{ $metal }})" fill-opacity=".44"/>
                        </g>
                    @endfor
                </g>
            @endforeach
            @foreach([0,1,2] as $ring)
                <ellipse class="lotus-ring" style="--delay:-{{ $ring*1.5 }}s" cy="31" rx="82" ry="15"/>
            @endforeach
            @break
        @case('pinisi')
            <g class="sailing">
                <path d="M-58 19H60L41 33H-36ZM-15 15V-51M15 15V-42M-64 11L-15-49 15-40 55 14" fill="none"/>
                <path d="M-18-39-57 14H-18ZM-10-43Q22-27 9 12H-10ZM19-36Q38-25 53 13H19ZM-15-50H5L-15-42Z" fill="url(#{{ $metal }})"/>
                <path d="M-48 23H51M-39 28H45"/>
            </g>
            @foreach([37,44,51] as $y)
                <path class="dusk-wave" style="--delay:-{{ $loop->index }}s" transform="translate(0 {{ $y }})" d="M-77 0q11-6 22 0t22 0t22 0t22 0t22 0t22 0t22 0"/>
            @endforeach
            @break
        @case('lentera')
            @foreach([-1,0,1] as $col)
                <g transform="translate({{ $col*52 }} -53) scale({{ $col ? .72 : 1 }})">
                    <g class="lantern" style="--delay:{{ -$loop->index*1.4 }}s">
                        <path d="M0 0V21M-14 21H14M-14 79H14M0 79V108M-4 89V105M4 89V105"/>
                        <path d="M-12 23C-45 35-45 65-12 77H12C45 65 45 35 12 23Z" fill="#b62523"/>
                        <ellipse class="lamp" cy="50" rx="23" ry="27" fill="url(#{{ $metal }})"/>
                        <ellipse cy="50" rx="10" ry="27"/>
                    </g>
                </g>
            @endforeach
            @break
        @case('merak')
            @for($i=-5;$i<=5;$i++)
                <g transform="rotate({{ $i*16 }} 0 31)">
                    <g class="fan-feather" style="--delay:{{ -abs($i)*.25 }}s">
                        <path d="M0 31V-46M0-13Q-24-48 0-56Q24-48 0-13Z" fill="#185e60"/>
                        <ellipse cy="-40" rx="7" ry="11" fill="url(#{{ $metal }})"/>
                        <circle cy="-39" r="4" fill="#0c3160"/>
                    </g>
                </g>
            @endfor
            <path d="M-6 43Q-21 36-6 5Q1-4-3-14Q-12-26 2-26L12-21 4-18Q1-5 10 7Q23 39 6 43Z" fill="#0c4363"/>
            @break
        @case('bianglala')
            <path d="M-34 53 0-6 34 53ZM-52 53H52M-26 53 0 0 26 53"/>
            <g transform="translate(0 -6)">
                <g class="fair-wheel">
                    <circle r="42"/><circle r="37" stroke-dasharray="2 3"/>
                    @for($i=0;$i<10;$i++)
                        <g transform="rotate({{ $i*36 }})">
                            <path d="M0 0V-42"/>
                            <g transform="translate(0 -42) rotate({{ -$i*36 }})">
                                <path class="fair-seat" fill="url(#{{ $metal }})" d="M0 0-7 8H7ZM-6 10H6L4 16H-4Z"/>
                            </g>
                        </g>
                    @endfor
                    <circle r="7" fill="currentColor"/>
                </g>
            </g>
            @break
        @case('rasi')
            <circle r="13" fill="url(#{{ $metal }})"/>
            @foreach([23,36,51] as $r)
                <circle r="{{ $r }}" opacity=".55" stroke-dasharray="2 3"/>
                <g class="planet" style="--period:{{ 6+$loop->index*5 }}s;--delay:-{{ 2+$loop->index*4 }}s">
                    <circle cx="{{ $r }}" r="{{ $loop->index+3 }}" fill="url(#{{ $metal }})"/>
                    <path d="M{{ -$r }} -5v10m-5-5h10"/>
                </g>
            @endforeach
            @break
        @case('deco')
            @for($i=0;$i<5;$i++)
                <g transform="scale({{ 1-$i*.14 }})">
                    <path class="deco-arch" style="--delay:{{ -$i*.5 }}s" d="M-55 48V-17H-39V-32H-21V-45L0-56 21-45V-32H39V-17H55V48" stroke-width="2"/>
                </g>
            @endfor
            <path d="M-60 48H60M-44 40H44M-29 32H29M0-12 8 0 0 12-8 0Z" fill="url(#{{ $metal }})"/>
            @break
        @case('kupu')
            <g class="butterfly">
                @foreach([-1,1] as $sign)
                    <g transform="scale({{ $sign }} 1)">
                        <g class="lace-wing">
                            <path d="M0 2Q8-42 60-47Q70-17 35 4Q62 26 35 43Q9 45 0 2Z" fill="url(#{{ $metal }})" fill-opacity=".4"/>
                            <path d="M0 2Q21-31 56-41L8 2 35 4 6 7 32 36Q9 32 0 2Z"/>
                            <ellipse transform="rotate(42 38 -11)" cx="38" cy="-11" rx="6" ry="12"/>
                            <circle cx="30" cy="20" r="7" fill="currentColor"/>
                        </g>
                        <path d="M0 16V-14Q1-26 10-31"/>
                    </g>
                @endforeach
            </g>
            @break
        @case('arunika')
            <g class="dawn">
                <circle r="25" fill="url(#{{ $metal }})"/><circle r="31" stroke-dasharray="1 4"/>
            </g>
            @foreach([0,1,2] as $layer)
                <g transform="translate(0 {{ 14*$layer }}) scale({{ $layer===1 ? -1 : 1 }} 1)">
                    <path class="ridge" style="--delay:-{{ $layer*3 }}s" d="M-90 21-59 1-49 5-31-16 3 13 33-8 66 10 90 21Z" fill="{{ ['#944e50','#6c3648','#462439'][$layer] }}"/>
                </g>
            @endforeach
            @break
        @case('lonceng')
            <path d="M0-28Q-35-67-41-40Q-38-20 0-28Q35-67 41-40Q38-20 0-28L-2-15" fill="url(#{{ $metal }})"/>
            @foreach([-1,1] as $sign)
                <g transform="scale({{ $sign }} 1) translate(13 -28)">
                    <g class="wedding-bell">
                        <path d="M0 0Q-22 1-19 32Q-19 43-30 50H30Q19 43 19 32Q22 1 0 0Z" fill="url(#{{ $metal }})"/>
                        <ellipse cy="51" rx="30" ry="5" fill="#203932"/>
                        <circle class="clapper" cy="55" r="6" fill="currentColor"/>
                    </g>
                </g>
            @endforeach
            @break
        @case('rona')
            @foreach([-1,1] as $side)
                <g transform="scale({{ $side }} 1)">
                    <path d="M0 29Q52 23 95-13Q80 9 50 9M48 15Q58-9 77-8Q68 5 48 15M23 23Q48 35 64 21Q49 15 23 23"/>
                    @foreach([0,1,2] as $petal)
                        <g transform="rotate({{ $petal*29 }} 0 24)">
                            <path class="peony" style="--lag:-{{ $petal }}s" d="M0 24Q-15-3 0-36Q28-10 0 24Z" fill="currentColor" fill-opacity=".27"/>
                        </g>
                    @endforeach
                </g>
            @endforeach
            @break
        @case('perak')
            <circle cx="-16" r="31" stroke-width="2"/>
            <circle cx="16" r="31" stroke-width="2"/>
            <circle class="silver-ring" cx="16" r="31" stroke-width="5" stroke-dasharray="10 185"/>
            <path d="M16-47 24-39 16-31 8-39Z" fill="currentColor"/>
            @break
        @case('nila')
            <path class="porcelain" d="M-42 40V0a42 42 0 0 1 84 0V40M-36 40V0a36 36 0 0 1 72 0V40M-54 40H54" stroke-width="2"/>
            <path d="M0-24 4-2 18 4 4 8 0 30-4 8-18 4-4-2Z" fill="currentColor"/>
            @break
        @case('delima')
            @foreach([-1,1] as $side)
                <g transform="scale({{ $side }} 1)">
                    <path class="silk-line" d="M0 4C80-74 64 36 0 4C42-4 23 40 60 29M0 4C68-59 53 25 0 4" stroke-width="3"/>
                </g>
            @endforeach
            <circle r="6" cy="4" fill="currentColor"/>
            @break
        @case('serambi')
            @foreach([-1,1] as $side)
                <g transform="scale({{ $side }} 1)">
                    <g class="garden-leaves">
                        <path d="M-8 31Q55 5 64-39" stroke-width="2"/>
                        @foreach([[13,21,12],[30,10,-4],[45,-5,-15],[55,-20,-30]] as [$x,$y,$angle])
                            <path transform="translate({{ $x }} {{ $y }}) rotate({{ $angle }})" d="M0 0Q20-16 36-6Q22 4 0 0ZM0 0Q-12-21 1-33Q8-16 0 0Z" fill="currentColor" fill-opacity=".52"/>
                        @endforeach
                    </g>
                </g>
            @endforeach
            @break
    @endswitch
    @if(!in_array($design, ['tenun', 'senja', 'teratai', 'arunika', 'pinisi', 'lentera', 'merak','rona','perak','nila','delima','serambi'], true))
        @foreach([-1,1] as $side)
            <g transform="scale({{ $side }} 1)">
                <path d="M65 0H112M75-4H102M75 4H102" stroke-width=".65"/>
                <path class="foil-spark" d="M73 0 80-2 82-10 84-2 91 0 84 2 82 10 80 2Z" fill="#fff4c4"/>
            </g>
        @endforeach
    @endif
</svg>
