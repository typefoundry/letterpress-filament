{{-- The one-time code of the sign-in --}}
<Html syntax="none" :lang="str_replace('_', '-', app()->getLocale())">
    <Head>@include('letterpress-filament::style')</Head>
    <Body class="page">
        <Preview>{{ $introLines[0] ?? $subject }}</Preview>
        <Container width="520">
            @include('letterpress-filament::brand')
            <Section class="card">
                <Heading h1 class="title">{{ $subject }}</Heading>
                <Section class="code"><Text class="code-text">{{ $code }}</Text></Section>
                @foreach ($introLines as $line)
                    {{-- The code is above --}}
                    @continue(str_contains((string) $line, $code))
                    <Text class="line">{{ $line }}</Text>
                @endforeach
            </Section>
        </Container>
    </Body>
</Html>
