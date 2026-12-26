{{-- A message with a button: the password reset, the verification of an address --}}
<Html syntax="none" :lang="str_replace('_', '-', app()->getLocale())">
    <Head>@include('letterpress-filament::style')</Head>
    <Body class="page">
        <Preview>{{ html_entity_decode(strip_tags((string) ($introLines[0] ?? $subject)), ENT_QUOTES | ENT_HTML5) }}</Preview>
        <Container width="520">
            @include('letterpress-filament::brand')
            <Section class="card">
                <Heading h1 class="title">{{ $title ?? $subject }}</Heading>
                @foreach ($introLines as $line)
                    <Text class="line">{{ html_entity_decode(strip_tags((string) $line), ENT_QUOTES | ENT_HTML5) }}</Text>
                @endforeach
                @if ($actionUrl)
                    <Button :href="$actionUrl" class="cta">{{ $actionText }}</Button>
                @endif
                @foreach ($outroLines as $line)
                    <Text class="line">{{ html_entity_decode(strip_tags((string) $line), ENT_QUOTES | ENT_HTML5) }}</Text>
                @endforeach
            </Section>
            @if ($actionUrl)
                <Section class="small">
                    <Text class="fine">{{ str_replace("\n", ' ', __("If you're having trouble clicking the \":actionText\" button, copy and paste the URL below\ninto your web browser:", ['actionText' => $actionText])) }}</Text>
                    <Text class="fine"><Anchor :href="$actionUrl" class="url">{{ $displayableActionUrl }}</Anchor></Text>
                </Section>
            @endif
        </Container>
    </Body>
</Html>
