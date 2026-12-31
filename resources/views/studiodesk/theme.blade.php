{{-- Thème StudioDesk : noir et blanc, angles droits, menu en texte seul. --}}
<style>
html{filter:grayscale(1)}
:root,[data-theme]{--color-primary:#000;--color-primary-content:#fff;--color-base-100:#fff;--color-base-200:#fff;--color-base-300:#000;--color-base-content:#000;--radius-box:0;--radius-field:0;--radius-selector:0;--rounded-box:0;--rounded-btn:0;--rounded-badge:0}
body{font-family:system-ui,sans-serif}h1,h2,.text-2xl{font-family:Georgia,serif;font-weight:400}
*{box-shadow:none!important;border-radius:0!important}
.card,.table{border:1px solid #000}
.menu svg{display:none}
.drawer-side>div{border-right:2px solid #000}
.menu a{border-bottom:1px solid #000}.menu a.mary-active-menu,.menu a.active{background:#000;color:#fff}
</style>
{{-- Sur grand écran, le menu latéral devient une barre horizontale. --}}
<style>@media(min-width:1024px){.drawer{display:flex;flex-direction:column}.drawer-side{order:1;position:static;height:auto;width:100%;overflow:visible;visibility:visible}.drawer-content{order:2;width:100%}.drawer-overlay{display:none}.drawer-side>div{width:100%!important;min-height:0;height:auto;transform:none;translate:none;border-right:0;border-bottom:2px solid #000}.drawer-side .menu{flex-direction:row;flex-wrap:wrap;width:100%}}</style>
{{-- Formulaires : une seule colonne, sections séparées par un trait, champs soulignés. --}}
<style>
main form{max-width:760px}
main form .grid{grid-template-columns:minmax(0,1fr)!important}
main form .card{border:0;border-top:2px solid #000;padding-left:0;padding-right:0}
main form .input,main form .select,main form .textarea{border:0;border-bottom:1px solid #000;padding-left:0;width:100%}
main form .input:focus-within,main form .select:focus,main form .textarea:focus{outline:2px solid #000;outline-offset:2px}
main form .btn{min-width:140px}
{{-- Listes non recomposées : titres en minuscules, lignes aérées, sans fond alterné. --}}
main .table{border:0}
main .table th{border-bottom:2px solid #000;color:#000;font-weight:700;text-transform:none}
main .table td{border-bottom:1px solid #000;padding-top:18px;padding-bottom:18px;background:#fff!important}
main .table td:first-child{font-family:Georgia,serif;font-size:1.15rem}
</style>
