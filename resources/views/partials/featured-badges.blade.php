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
        {{-- Machroui --}}
        <a href="https://machroui.com/s/tabi?utm_source=badge" target="_blank" rel="noopener"><img src="https://machroui.com/api/badge?slug=tabi" alt="Featured on Machroui" width="240" height="56" /></a>
        {{-- Hunt Startup --}}
        <a target="_blank" href="https://huntstartup.com"><img src="https://huntstartup.com/badge-dark.svg" alt="Hunt Startup" height="54"></a>
        {{-- Shipycorn --}}
        <a href="https://shipycorn.com" target="_blank" rel="noopener"><img src="https://shipycorn.com/images/badges/shipycorn.badge.svg" alt="Featured on Shipycorn" width="150" height="54" /></a>
        {{-- Better Launch --}}
        <a href="https://www.betterlaunch.co/product/tabi-06f5"><img src="https://www.betterlaunch.co/badge-seen-dark.svg" alt="Tabi on Better Launch" width="200" height="56"></a>
        {{-- Findly.tools --}}
        <a href="https://findly.tools/tabi?utm_source=tabi" target="_blank" rel="noopener noreferrer"><img src="https://findly.tools/badges/findly-tools-badge-light.svg" alt="Featured on Findly.tools" width="175" height="55" /></a>
        {{-- Smol Launch --}}
        <a href="https://smollaunch.com" target="_blank" rel="noopener"> <img src="https://smollaunch.com/badges/featured.svg" alt="Featured on Smol Launch" loading="lazy" width="250" height="60" /> </a>
        {{-- Foundrlist --}}
        <a href="https://foundrlist.com/product/tabi?utm_source=badge&utm_medium=embed" target="_blank" rel="noopener"> <img src="https://foundrlist.com/api/badge/tabi" alt="Featured on FoundrList" width="150" height="48" /> </a>
        {{-- StartupTrusted --}}
        <a href="https://startuptrusted.com?ref=tabitrack.com" target="_blank" rel="noopener"> <img src="https://startuptrusted.com/api/badge?type=featured&style=light" alt="Tabi on StartupTrusted" width="240" height="54" /> </a>
        {{-- RankCert --}}
        <a href="https://rankcert.com/product/tabitrack" target="_blank" rel="nofollow noopener"> <img src="https://rankcert.com/badge/tabitrack?style=card&theme=light" alt="Tabi on RankCert" width="240" height="64" /> </a>
        {{-- BuiltByIndies --}}
        <a href="https://builtbyindies.com/products/tabi?utm_source=badge&utm_medium=embed&utm_campaign=live" target="_blank"><img src="https://builtbyindies.com/badge/16fe6046-92de-4bbe-a08c-0ec5f877445b.svg" alt="BuiltByIndies" height="60" /></a>
        {{-- Spot Startups --}}
        <a href="https://spotstartups.com" target="_blank"> <img src="https://spotstartups.com/assets/badges/spotstartups.com_badge_light.svg" width="175" height="55" alt="Featured on Spot Startups - A Free Product Hunt Alternative" /> </a>
        {{-- Super Launch --}}
        <a href="https://www.superlaun.ch/products/5965" target="_blank" rel="noopener"><img src="https://www.superlaun.ch/badge.png" alt="Featured on Super Launch" width="300" height="300" /></a>
        {{-- ProofStories --}}
        <a href="https://proofstories.io/directory/products/tabi/" target="_blank" rel="noopener"><img src="https://proofstories.io/directory/badges/l/tabi.svg" alt="Listed on ProofStories" height="44" /></a>
        {{-- Launch List --}}
        <a href="https://launch-list.org/product/tabi" target="_blank" style="display: block; width: fit-content;"><img src="https://launch-list.org/badges/svg/launch_list_badge_live.svg" alt="Launch List Badge" style="height: 50px;" /></a>
        {{-- Twelve Tools --}}
        <a href="https://twelve.tools" target="_blank"><img src="https://twelve.tools/badge0-white.svg" alt="Featured on Twelve Tools" width="148" height="40"></a>
        {{-- Nick Launches --}}
        <a href="https://nicklaunches.com/products/tabi/" target="_blank" rel="noopener"><img src="https://nicklaunches.com/badges/featured.png" alt="Tabi on Nick Launches" width="244" height="56" /></a>
        {{-- Aura --}}
        <a href="https://auraplusplus.com/projects/tabi" target="_blank" rel="noopener" title="View this project on Aura++"><img src="https://auraplusplus.com/images/badges/featured-on-light.svg" alt="Featured on Aura++" width="150" height="44" /></a>
        {{-- Startup Fast --}}
        <a href="https://startupfa.st" target="_blank" title="Powered by Startup Fast"><img src="https://startupfa.st/images/badges/powered-by-light.svg" alt="Powered by Startup Fast" width="150" height="44" /></a>
        {{-- Acid Tools --}}
        <a target="_blank" href="https://acidtools.com/ai/tabitrack"><img src="https://acidtools.com/assets/images/badge.png" alt="Acid Tools" height="54" loading="lazy"></a>
        {{-- SaaSGrow --}}
        <a href="https://saasgrow.app?ref=tabitrack.com" target="_blank" rel="noopener"><img src="https://saasgrow.app/api/badge?type=featured&style=light" alt="Tabi on SaaSGrow" width="240" height="54" /></a>
        {{-- Startups Lab --}}
        <a href="https://startupslab.site" target="_blank" rel="noopener"><img src="https://cdn.startupslab.site/site-images/logos/badges/badge-dark.png" alt="Launched on Startups Lab" width="220" height="64" /></a>
        {{-- Roozna --}}
        <a href="https://roozna.com/project/tabi" target="_blank" rel="noopener"><img src="https://roozna.com/api/badge/tabi" alt="Featured on Roozna" width="200" height="50" /></a>
        {{-- IndieTools --}}
        <a href="https://www.indietools.app/products/tabi" target="_blank" rel="noopener"><img src="https://www.indietools.app/badges/listed-on-indietools-light.png" alt="Listed on IndieTools" width="176" height="56" /></a>
        {{-- StartupOrbit --}}
        <a href="https://startuporbit.app/product/tabitrack" target="_blank"><img src="https://startuporbit.app/api/badge/tabitrack.svg" alt="Featured on StartupOrbit" width="200" height="54" /></a>
        {{-- Oribisoft --}}
        <a href="https://www.oribisoft.com/products/tabi-e294a318" target="_blank" rel="noopener noreferrer"><img src="https://www.oribisoft.com/api/badges/21d53772-f6be-4f0e-9545-95c6545a5c5b?type=featured&amp;theme=light&amp;size=standard" alt="Featured on Oribisoft" width="400" height="150" /></a>
        {{-- Good AI Tools --}}
        <a target="_blank" href="https://goodaitools.com/ai/tabitrack"><img src="https://goodaitools.com/assets/images/badge.png" alt="Good AI Tools" height="54" loading="lazy"></a>
        {{-- DeepLaunch.io --}}
        <a href="https://deeplaunch.io" target="_blank"><img src="https://deeplaunch.io/badge/badge_light.svg" alt="Featured on DeepLaunch.io" width="200" height="54" /></a>
        {{-- DailyPings --}}
        <a href="https://dailypings.com/p/tabi" target="_blank" rel="noopener" title="Featured on DailyPings"><img src="https://dailypings.com/badge.svg" alt="Featured on DailyPings" width="179" height="32" /></a>
        {{-- WeekHack --}}
        <a href="https://www.weekhack.com/launches/tabi" target="_blank"><img src="https://www.weekhack.com/api/badge/tabi" alt="Tabi on WeekHack" width="250" height="54" /></a>
        {{-- UsefulShelf --}}
        <a href="https://usefulshelf.co/apps/tabi?utm_source=tabitrack.com&amp;utm_medium=referral&amp;utm_campaign=badge&amp;utm_content=lime" target="_blank" rel="nofollow noopener"><img src="https://usefulshelf.co/badge/tabi.svg?theme=lime" alt="Featured on UsefulShelf" width="248" height="66"></a>
        {{-- ProductsFarm --}}
        <a href="https://productsfarm.com/product/tabi" target="_blank"><img src="https://productsfarm.com/api/badge/tabi" alt="tabi on ProductsFarm" width="220" height="48" /></a>
        {{-- ProductPerch --}}
        <a href="https://productperch.com/products/tabi/?ref=badge" target="_blank" rel="noopener"><img src="https://productperch.com/badges/launching-today-light.svg" alt="Launching today on ProductPerch" width="220" height="54"></a>
        {{-- Invent List --}}
        <a href="https://inventlist.com/sites/tabi"><img src="https://inventlist.com/sites/tabi/badge/listed" alt="Tabi on InventList" /></a>
        {{-- IndieHustles --}}
        <a href="https://indiehustles.com" target="_blank" title="Featured on IndieHustles"><img src="https://indiehustles.com/badge/featured.svg" alt="Featured on IndieHustles" width="220" height="56" /></a>
    </div>
</div>
