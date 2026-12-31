<span class="gold-motion" data-motif="{{ $design }}" aria-hidden="true" style="--foil:{{ $foil }}">
    @foreach(['start', 'end'] as $side)
        <svg class="gold-vignette gold-{{ $side }}" viewBox="0 0 100 100" fill="none" stroke="currentColor" stroke-width=".85" stroke-linejoin="round" stroke-linecap="round">
            @switch($design)
                @case('pendopo')
                    <g class="cloud-bank">
                        <path d="M2 39h58c18 0 13-15 4-12C63 12 43 12 42 24c-9-5-15 1-15 6H7m14 4h35c5 0 5-6 1-6s-5 3-4 4"/>
                        <path d="M7 44h29m5 0h10M1 51h16"/>
                    </g>
                    <path class="flight" d="M54 56q5-2 9 3 3-7 9-6M72 45q3 0 6 3 2-5 7-5"/>
                    @break
                @case('tenun')
                    @foreach([0, 1, 2] as $row)
                        <g transform="translate({{ 10 + 18*$row }} 10)">
                            <path class="thread" style="--phase:-{{ $row }}s" d="M0 0h16v4h-4v4H8v4H4v4H0ZM0 23l7-7 7 7-7 7ZM7 20v6m-3-3h6"/>
                        </g>
                    @endforeach
                    <path class="thread" d="M10 49l6-6 6 6-6 6Zm0 18 6-6 6 6-6 6Z"/>
                    @break
                @case('purnama')
                @case('midnight')
                    <path class="constellation" stroke-opacity=".55" d="M12 84 19 54 40 41 31 19 63 14 83 28"/>
                    @foreach([[12,84],[19,54],[40,41],[31,19],[63,14],[83,28]] as [$x,$y])
                        <circle cx="{{ $x }}" cy="{{ $y }}" r="1.5" fill="currentColor" class="star" style="--phase:-{{ $loop->index * .7 }}s"/>
                    @endforeach
                    @if($design === 'purnama')
                        <path class="meteor" d="M84 11 51 44" stroke-width="1.4"/>
                    @else
                        <g class="compass" transform-origin="40 41">
                            <circle cx="40" cy="41" r="13"/>
                            <path d="m40 22 3 16 16 3-16 3-3 16-3-16-16-3 16-3Z"/>
                        </g>
                    @endif
                    @break
                @case('sogan')
                    @foreach([[24,24],[56,24],[24,56]] as [$x,$y])
                        <g transform="translate({{ $x }} {{ $y }})">
                            <g class="kawung" style="--phase:-{{ $loop->index * 2 }}s">
                                @foreach([0,90,180,270] as $angle)
                                    <path transform="rotate({{ $angle }})" d="M1 1Q-1 14 14 14Q14-1 1 1ZM4 4l6 6"/>
                                @endforeach
                                <circle r="1.8" fill="currentColor"/>
                            </g>
                        </g>
                    @endforeach
                    @break
                @case('burgundy')
                    <g class="rose">
                        @foreach([0,72,144,216,288] as $angle)
                            <path transform="rotate({{ $angle }} 29 29)" d="M29 29C1 27 15 2 26 9C42 0 48 20 29 29ZM29 26Q22 21 23 14"/>
                        @endforeach
                        <circle cx="29" cy="29" r="5" fill="currentColor"/>
                    </g>
                    <path d="M44 36Q74 44 81 16Q54 15 44 36ZM36 44Q44 74 16 81Q15 54 36 44Z"/>
                    @break
                @case('emerald')
                    <g class="frond">
                        <path d="M4 84Q18 23 85 6"/>
                        @foreach([0,1,2,3,4] as $i)
                            <path transform="rotate({{ $i*15 }} 92 92)" d="M9 68Q-2 53 5 41Q16 51 9 68ZM9 68Q18 49 33 51Q24 67 9 68Z"/>
                        @endforeach
                    </g>
                    @break
                @case('senja')
                    <g class="sunset">
                        <circle cx="34" cy="34" r="16" fill="currentColor" fill-opacity=".28"/>
                        @for($i=0;$i<24;$i++)
                            <path transform="rotate({{ $i*15 }} 34 34)" d="M34 13V{{ $i%2 ? 8 : 3 }}"/>
                        @endfor
                    </g>
                    @break
                @case('onyx')
                    <path class="facet" d="M10 85V10H85L10 85ZM10 56 56 10M10 34 34 10M10 10l37 37M14 77V14H77Z"/>
                    <path class="gem" d="M53 53h14v14H53ZM53 60l7-7 7 7-7 7Z"/>
                    @break
            @endswitch
        </svg>
    @endforeach
    @foreach([6, 93, 14, 87, 4, 96, 11, 89] as $x)
        <i style="left:{{ $x }}%;top:{{ 9 + ($loop->index * 37)%82 }}%;--phase:-{{ $loop->index*1.7 }}s"></i>
    @endforeach
</span>
