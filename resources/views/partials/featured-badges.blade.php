{{--
    Directory "Featured on" badges for tabitrack.com (homepage only, included from app.blade.php).
    Server-rendered on purpose: directories verify badges from the raw HTML, and the Vue app renders client-side.
    Keep each snippet exactly as the directory gave it (links and image URLs are checked). Size is evened out by the CSS below.
--}}
<style>
    #featured-on { padding: 24px 16px 40px; text-align: center; font-family: ui-sans-serif, system-ui, sans-serif; }
    #featured-on p { margin: 0 0 14px; font-size: 12px; letter-spacing: .06em; text-transform: uppercase; color: #8a8a8a; }
    #featured-on .badges { display: flex; flex-wrap: wrap; justify-content: center; align-items: center; gap: 12px; max-width: 1100px; margin: 0 auto; }
    #featured-on .badges a { display: inline-block; line-height: 0; }
    #featured-on .badges img { height: 48px !important; width: auto !important; }
</style>
<div id="featured-on">
    <p>Featured on</p>
    <div class="badges">
        <a href="https://machroui.com/s/tabi?utm_source=badge" target="_blank" rel="noopener"><img src="https://machroui.com/api/badge?slug=tabi" alt="Featured on Machroui" width="240" height="56" /></a>
        <a href="https://shipycorn.com" target="_blank" rel="noopener"><img src="https://shipycorn.com/images/badges/shipycorn.badge.svg" alt="Featured on Shipycorn" width="150" height="54" /></a>
        <a href="https://www.superlaun.ch/products/5965" target="_blank" rel="noopener"><img src="https://www.superlaun.ch/badge.png" alt="Featured on Super Launch" width="300" height="300" /></a>
        <a href="https://proofstories.io/directory/products/tabi/" target="_blank" rel="noopener"><img src="https://proofstories.io/directory/badges/l/tabi.svg" alt="Listed on ProofStories" height="44" /></a>
        <a href="https://launch-list.org/product/tabi" target="_blank" style="display: block; width: fit-content;"><img src="https://launch-list.org/badges/svg/launch_list_badge_live.svg" alt="Launch List Badge" style="height: 50px;" /></a>
        <a target="_blank" href="https://huntstartup.com"><img src="https://huntstartup.com/badge-dark.svg" alt="Hunt Startup" height="54"></a>
        <a href="https://www.betterlaunch.co/product/tabi-06f5"><img src="https://www.betterlaunch.co/badge-seen-dark.svg" alt="Tabi on Better Launch" width="200" height="56"></a>
    </div>
</div>
