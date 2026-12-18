<style>
    .site-footer { background: #fff; color: rgba(255,255,255,.88); }
    .footer-inner { width: min(1180px, calc(100% - 48px)); margin: 0 40px; display: grid; grid-template-columns: minmax(0, 1.2fr) repeat(3, minmax(0, 1fr)); gap: clamp(28px, 6vw, 64px); padding: 64px 0; }
    .footer-brand { display: flex; flex-direction: column; gap: 18px; }
    .footer-logos { display: flex; flex-wrap: wrap; align-items: center; gap: 18px; }
    .footer-logo-smc { display: block; width: 215px; height: auto; }
    .footer-logo-ryd { display: block; width: 112px; height: auto; }
    .footer-text { max-width: 320px; margin: 0; color: rgba(89,85,85,.88); font-size: 14px; line-height: 1.8; }
    .footer-socials { display: grid; gap: 15px; }
    .footer-socials-title { margin: 0; color: #33445d; font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
    .footer-social-links { display: flex; align-items: center; gap: 12px; }
    .footer-social-link { display: grid; width: 46px; height: 46px; place-items: center; border: 1px solid #dce5f0; border-radius: 50%; background: #f3f7fc; color: #24477d; transition: color .18s ease, background .18s ease, border-color .18s ease, transform .18s ease; }
    .footer-social-link:hover { transform: translateY(-2px); border-color: #24477d; background: #24477d; color: #fff; }
    .footer-social-link:focus-visible { outline: 3px solid rgba(36,71,125,.28); outline-offset: 3px; }
    .footer-social-link svg { display: block; width: 19px; height: 19px; }
    .youtube-icon svg{ display: block; width: 26px; height: 26px; }
    .footer-heading { margin: 0 0 16px; color: #000; font-size: 13px; font-weight: 750; letter-spacing: .16em; text-transform: uppercase; }
    .footer-list { display: grid; gap: 10px; margin: 0; padding: 0; list-style: none; }
    .footer-list a { color: rgba(89,85,85,.88); text-decoration: none; font-size: 14px; transition: color .2s; }
    .footer-list a:hover { color: #1769c2; }
    .footer-contact { display: flex; flex-direction: column; }
    .footer-contact-item { display: grid; gap: 4px; padding-bottom: 10px; }
    .footer-contact-label { color: rgba(89,85,85,.58); font-size: 11px; letter-spacing: .14em; text-transform: uppercase; }
    .footer-contact-value { color: rgba(89,85,85,.86); font-size: 14px; line-height: 1.8; }
    .footer-bottom { border-top: 1px solid rgba(255,255,255,.12); }
    .footer-bottom-inner { margin: 0 auto; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; padding: 18px 40px; background: #0f1f3b; }
    .footer-copy { margin: 0; color: rgba(255,255,255,.56); font-size: 13px; }
    .footer-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 16px; color: rgba(255,255,255,.56); font-size: 13px; }
    .footer-meta a { color: rgba(255,255,255,.72); text-decoration: none; }
    .footer-meta a:hover { color: #fff; }
    @media (max-width: 980px) { .footer-inner { grid-template-columns: repeat(2, minmax(0, 1fr));  margin: 0 auto; } .footer-brand { grid-column: auto; } }
    @media (max-width: 760px) { .footer-inner { width: calc(100% - 40px); gap: 28px 20px; padding: 34px 0; } .footer-bottom-inner { padding: 18px 20px; flex-direction: column;} }
    @media (max-width: 480px) { .footer-inner { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 28px; } .footer-brand { grid-column: 1 / -1; } }
</style>
