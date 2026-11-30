<?php
$html = do_shortcode( '[typed string0="Hello there" typespeed="30"]' );
if ( ! str_contains( $html, 'typed-me' ) || ! str_contains( $html, 'Hello there' ) || ! str_contains( $html, 'data-type-speed="30"' ) ) throw new RuntimeException( 'Typing shortcode configuration did not render' );
$effect = new nine93Typed();
$safe = $effect->do_shortcode( array( 'string0' => '<strong>Hello</strong><script>unsafe</script>', 'string-invalid' => 'ignored' ) );
if ( ! str_contains( $safe, '&lt;strong&gt;Hello&lt;/strong&gt;' ) || str_contains( $safe, '&lt;script&gt;' ) || str_contains( $safe, 'data-string-invalid' ) ) throw new RuntimeException( 'Typed markup or attribute names not filtered as expected' );
echo "PASS typing shortcode configuration\n";
