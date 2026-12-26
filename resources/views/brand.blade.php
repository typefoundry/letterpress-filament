<Section class="brand">
    @if ($brand->logo)
        <Img :src="$brand->logo" :alt="$brand->name" :width="$brand->logoWidth" />
    @else
        <Row nostack>
            <Column class="initial"><Text data-skip-in-text class="initial-text">{{ $brand->initial }}</Text></Column>
            <Column class="brand-name"><Text class="name">{{ $brand->name }}</Text></Column>
        </Row>
    @endif
</Section>
