u<?php
/**
 * Plugin Name:       C-SK Editor
 * Plugin URI:        https://github.com/aminkheddache-dotcom/Creeper-SK-Editor
 * Description:       Embed a full Minecraft Skript IDE into any page using the [sk_editor] shortcode. Features Monaco editor, live Minecraft preview, GUI builder, snippets, marketplace, and more.
 * Version:           1.0.0
 * Author:            C-SK Editor
 * License:           Apache License 2.0
 * Text Domain:       creeper-sk-editor
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

class Creeper_SK_Editor {

    public static function init() {
        add_action( 'wp_head',   [ __CLASS__, 'output_styles'  ], 99 );
        add_action( 'wp_footer', [ __CLASS__, 'output_editor'  ],  5 );
        add_shortcode( 'sk_editor', [ __CLASS__, 'render_shortcode' ] );
    }

    /**
     * Render the [sk_editor] shortcode.
     * Returns a launch button that opens the Creeper SK Editor overlay.
     */
    public static function render_shortcode( $atts ) {
        global $post;
        if ( ! is_a( $post, 'WP_Post' ) ) return '';
        $atts = shortcode_atts( [
            'label' => 'Open C-SK Editor',
            'class' => '',
        ], $atts, 'sk_editor' );
        $label = esc_html( $atts['label'] );
        $extra = esc_attr( $atts['class'] );
        $cls   = 'csk-editor-launch-btn' . ( $extra ? ' ' . $extra : '' );
        $js = 'if(typeof window.cskOpenEditor===\'function\'){window.cskOpenEditor();}else{var ov=document.getElementById(\'mlp-skript-overlay\');if(ov){ov.classList.add(\'mlp-sk-active\');document.documentElement.classList.add(\'mlp-sk-editor-active\');}}';
        return sprintf(
            '<button type="button" class="%s" onclick="%s"'
            . ' style="background:#009eca;color:#fff;padding:11px 26px;border:none;border-radius:6px;'
            . 'font-size:.95rem;font-weight:700;cursor:pointer;font-family:\'JetBrains Mono\',monospace;'
            . 'letter-spacing:.03em;transition:opacity .15s;"'
            . ' onmouseover="this.style.opacity=\'.85\'" onmouseout="this.style.opacity=\'1\'">%s</button>',
            esc_attr( $cls ),
            esc_attr( $js ),
            $label
        );
    }

        public static function output_styles() {
        global $post;
        if ( ! is_a( $post, 'WP_Post' ) || ! has_shortcode( $post->post_content, 'sk_editor' ) ) return;
        ?>
<style id="csk-editor-styles">
:root {
    --mlp-bg: #0e0e0e;
    --mlp-surface: #161616;
    --mlp-border: #2a2a2a;
    --mlp-text: #f0f0f0;
    --mlp-text-muted: #888;
    --mlp-font: 'JetBrains Mono','Fira Code',monospace;
}
/* Authentic Minecraft bitmap typeface, used only inside the "View on Minecraft"
   preview (chat, hotbar counts, inventory) so that view reads like the real game. */
@font-face {
    font-family: 'Minecraft';
    src: url('https://cdn.jsdelivr.net/gh/IdreesInc/Minecraft-Font@master/Minecraft.ttf') format('truetype');
    font-display: swap;
}
/* ── Skript Editor Overlay ─────────────────────────────── */
#mlp-skript-overlay {
    display: none; position: fixed; inset: 0; z-index: 2147483646;
    background: var(--mlp-bg); flex-direction: column;
    font-family: var(--mlp-font); overflow: hidden;
}
#mlp-skript-overlay.mlp-sk-active { display: flex; }

/* ── Topbar ─────────────────────────────────────────────── */
#mlp-sk-topbar {
    display: flex; align-items: center; gap: 0; padding: 0;
    height: 46px; background: #009eca;
    border-bottom: 1px solid #0088b0; flex-shrink: 0;
    overflow-x: auto; overflow-y: hidden;
}
#mlp-sk-brand {
    display: flex; align-items: center; gap: 9px; height: 100%;
    padding: 0 18px; background: #0088b0;
    border-right: 1px solid #0077a0; min-width: 200px; flex-shrink: 0;
    font-size: .88rem; font-weight: 700; color: #fff;
    letter-spacing: .03em; box-sizing: border-box; user-select: none;
}
#mlp-sk-back {
    display: inline-flex; align-items: center; gap: 6px; padding: 0 16px;
    height: 100%; background: transparent; border: none; border-radius: 0;
    color: rgba(255,255,255,.92); font-size: .8rem; font-weight: 500;
    cursor: pointer; font-family: inherit; transition: background .12s;
    white-space: nowrap; flex-shrink: 0;
}
#mlp-sk-back:hover { background: rgba(0,0,0,.12); color: #fff; }
#mlp-sk-title {
    flex: 1; font-size: .83rem; font-weight: 700; color: #fff;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    min-width: 0; padding: 0 8px;
}
#mlp-sk-title span {
    display: inline-flex; align-items: center; gap: 6px; padding: 2px 8px;
    background: rgba(0,0,0,.18); color: #fff; border-radius: 4px;
    font-size: .62rem; font-weight: 700; letter-spacing: .06em;
    text-transform: uppercase; margin-left: 8px;
}
.mlp-sk-btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 8px 18px; border-radius: 5px; font-family: inherit;
    font-size: .88rem; font-weight: 700; cursor: pointer;
    border: 1px solid transparent; white-space: nowrap;
    transition: opacity .15s, background .15s, border-color .15s, color .15s;
    flex-shrink: 0;
}
.mlp-sk-btn:disabled { opacity: .5; cursor: not-allowed; }
#mlp-sk-save { background: rgba(0,0,0,.2); border-color: rgba(255,255,255,.2); color: rgba(255,255,255,.9); }
#mlp-sk-save:hover:not(:disabled) { background: rgba(0,0,0,.3); color: #fff; }
#mlp-sk-export { background: rgba(0,0,0,.2); border-color: rgba(255,255,255,.2); color: rgba(255,255,255,.9); }
#mlp-sk-export:hover:not(:disabled) { background: rgba(0,0,0,.3); color: #fff; }
#mlp-sk-fullscreen-btn {
    background: rgba(0,0,0,.2); border-color: rgba(255,255,255,.2);
    color: rgba(255,255,255,.9); padding: 5px 9px; margin-right: 8px;
}
#mlp-sk-fullscreen-btn:hover { background: rgba(0,0,0,.3); color: #fff; }

/* ── Floating AI Chat FAB ──────────────────────────────── */
/* Floating AI Chat FAB removed — AI accessible via sidebar "Use AI 4 Coding" button */
#mlp-sk-chat-fab { display: none !important; }

/* Fullscreen mode */
#mlp-skript-overlay.mlp-sk-fullscreen #mlp-sk-topbar,
#mlp-skript-overlay.mlp-sk-fullscreen #mlp-sk-tabbar,
#mlp-skript-overlay.mlp-sk-fullscreen #mlp-sk-statusbar { display: none !important; }


/* ── Tab bar ─────────────────────────────────────────────── */
#mlp-sk-tabbar {
    display: flex; align-items: center; gap: 0; padding: 0 14px;
    height: 36px; background: var(--mlp-surface);
    border-bottom: 1px solid var(--mlp-border); flex-shrink: 0; overflow-x: auto;
}
.mlp-sk-tab {
    display: inline-flex; align-items: center; gap: 6px; padding: 0 14px;
    height: 100%; border: none; border-bottom: 2px solid transparent;
    background: transparent; color: var(--mlp-text-muted); font-family: inherit;
    font-size: .73rem; font-weight: 600; cursor: pointer; white-space: nowrap;
    transition: color .12s, border-color .12s;
}
.mlp-sk-tab .mlp-sk-dot { width: 7px; height: 7px; border-radius: 50%; display: inline-block; }
.mlp-sk-tab.mlp-sk-tab-active { color: var(--mlp-text); border-bottom-color: #22c55e; }
.mlp-sk-tabbar-btn {
    margin-left: 6px; padding: 3px 10px; font-size: .72rem; align-self: center;
    background: transparent; border: 1px solid var(--mlp-border);
    color: var(--mlp-text-muted); font-family: inherit; font-weight: 600;
    border-radius: 4px; cursor: pointer; white-space: nowrap;
    display: inline-flex; align-items: center; gap: 5px;
    transition: border-color .15s, color .15s, background .15s;
}
.mlp-sk-tabbar-btn:hover { border-color: #22c55e; color: #4ade80; }
.mlp-sk-tabbar-btn.mlp-sk-btn-active { border-color: #22c55e; color: #4ade80; background: rgba(34,197,94,.08); }

/* ── Sidebar ─────────────────────────────────────────────── */
#mlp-sk-sidebar {
    width: 200px; flex-shrink: 0; background: #3a3a3a;
    border-right: 1px solid var(--mlp-border);
    display: flex; flex-direction: column; overflow: hidden;
}
#mlp-sk-sidebar-header {
    padding: 0; border-bottom: 1px solid var(--mlp-border); flex-shrink: 0;
}
#csk-sidebar-brand {
    display: flex; align-items: center; gap: 10px;
    padding: 12px 14px 10px;
    background: linear-gradient(135deg, #1e2e1a 0%, #142010 100%);
}
#csk-sidebar-brand svg { flex-shrink: 0; filter: drop-shadow(0 2px 4px rgba(0,0,0,.7)); }
#csk-sidebar-brand-text { display: flex; flex-direction: column; gap: 1px; min-width: 0; }
#csk-sidebar-brand-name {
    font-size: .82rem; font-weight: 800; color: #e2ffd6;
    letter-spacing: .04em; line-height: 1; white-space: nowrap;
}
#csk-sidebar-brand-sub {
    font-size: .58rem; font-weight: 600; color: #5a8c4a;
    text-transform: uppercase; letter-spacing: .1em; line-height: 1;
}
#mlp-sk-sidebar-nav { flex: 1; overflow-y: auto; padding: 6px 0; }
#mlp-sk-sidebar-nav::-webkit-scrollbar { width: 4px; }
#mlp-sk-sidebar-nav::-webkit-scrollbar-thumb { background: var(--mlp-border); border-radius: 2px; }
.mlp-sk-sidebar-action {
    display: flex; align-items: center; gap: 8px; width: 100%;
    padding: 8px 14px; background: transparent; border: none;
    color: var(--mlp-text-muted); font-family: inherit; font-size: .75rem;
    font-weight: 500; cursor: pointer; text-align: left;
    transition: background .1s, color .1s;
}
.mlp-sk-sidebar-action:hover { background: rgba(255,255,255,.05); color: #fff; }
.mlp-sk-sidebar-divider { margin: 6px 14px; height: 1px; background: var(--mlp-border); }
.mlp-sk-sidebar-file {
    display: flex; align-items: center; gap: 8px; width: 100%; padding: 7px 14px;
    background: transparent; border: none; border-left: 2px solid transparent;
    color: var(--mlp-text-muted); font-family: var(--mlp-font); font-size: .71rem;
    font-weight: 400; cursor: pointer; text-align: left;
    transition: background .1s, color .1s;
}
.mlp-sk-sidebar-file:hover { background: rgba(255,255,255,.04); color: #ccc; }
.mlp-sk-sidebar-file.mlp-sk-sidebar-active {
    background: rgba(34,197,94,.1); border-left-color: #22c55e; color: #4ade80; font-weight: 600;
}
#mlp-sk-sidebar-footer {
    padding: 8px 14px; border-top: 1px solid var(--mlp-border);
    font-size: .62rem; color: var(--mlp-text-muted); flex-shrink: 0;
}
.mlp-sk-file-row { display: flex; align-items: center; position: relative; }
.mlp-sk-file-row .mlp-sk-sidebar-file {
    flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis;
    white-space: nowrap; border-left: none !important; padding-right: 4px;
}
.mlp-sk-file-row.mlp-sk-sidebar-active .mlp-sk-sidebar-file {
    background: rgba(34,197,94,.1); color: #4ade80; font-weight: 600;
}
.mlp-sk-file-actions { display: none; align-items: center; gap: 2px; padding-right: 6px; flex-shrink: 0; }
.mlp-sk-file-row:hover .mlp-sk-file-actions { display: flex; }
.mlp-sk-file-act-btn {
    display: inline-flex; align-items: center; justify-content: center;
    width: 20px; height: 20px; background: transparent; border: none;
    border-radius: 3px; color: var(--mlp-text-muted); cursor: pointer; padding: 0;
    transition: background .12s, color .12s; flex-shrink: 0;
}
.mlp-sk-file-act-btn:hover { background: rgba(255,255,255,.1); color: #d4d4d4; }
.mlp-sk-file-del-btn:hover { background: rgba(239,68,68,.15); color: #f87171; }
.mlp-sk-sidebar-dir {
    display: flex; align-items: center; gap: 6px; padding: 6px 14px 3px;
    font-size: .63rem; font-weight: 700; color: #f59e0b;
    text-transform: uppercase; letter-spacing: .05em; user-select: none;
}
.mlp-sk-file-row[draggable] { cursor: grab; }
.mlp-sk-file-row[draggable]:active { cursor: grabbing; }
.mlp-sk-file-row.mlp-sk-drag-source { opacity: .3; }
.mlp-sk-file-row.mlp-sk-drop-above { border-top: 2px solid #22c55e; margin-top: -2px; }
.mlp-sk-file-row.mlp-sk-drop-below { border-bottom: 2px solid #22c55e; }
.mlp-sk-sidebar-dir.mlp-sk-dir-drop-target { background: rgba(34,197,94,.14); border-radius: 4px; color: #86efac; }
.mlp-sk-sidebar-dir * { pointer-events: none; } /* prevent SVG/text children stealing drag events from the folder row */

/* ── Main split ──────────────────────────────────────────── */
#mlp-sk-main { flex: 1; display: flex; flex-direction: row; overflow: hidden; min-height: 0; }
#mlp-sk-content-area { flex: 1; display: flex; flex-direction: column; min-width: 0; min-height: 0; overflow: hidden; }
#mlp-sk-editor-wrap {
    flex: 1; display: flex; flex-direction: column;
    min-width: 0; min-height: 0; position: relative; overflow: hidden;
}
#mlp-sk-editor { position: absolute; inset: 0; width: 100%; height: 100%; }

/* When joined, the prompt is chat-style (purple tint) */
/* Run button label changes when joined */
/* Hide the separate MC chat bar — console handles everything now */
/* ── Admin console (shown only when Console button is toggled on) ─────────────────── */
.mlp-sk-out-line { display: block; }
.mlp-sk-out-err  { color: #f87171; }
.mlp-sk-out-warn { color: #fbbf24; }
.mlp-sk-out-info { color: #60a5fa; font-style: italic; font-size: .72rem; }
.mlp-sk-out-ok   { color: #34d399; font-size: .72rem; }

/* ── Minecraft chat message preview ─────────────────────── */
.mlp-sk-chat-preview-line {
    display: flex; align-items: baseline; gap: 8px; margin: 3px 0;
    padding: 4px 8px; background: rgba(255,255,255,.03);
    border-left: 2px solid #333; border-radius: 0 3px 3px 0;
}
.mlp-sk-chat-preview-text {
    font-family: 'Minecraft', var(--mlp-font); font-size: .8rem;
    line-height: 1.5; word-break: break-word;
}
.mlp-sk-chat-preview-target {
    margin-left: auto; flex-shrink: 0; font-size: .6rem;
    color: #555; text-transform: uppercase; letter-spacing: .04em; white-space: nowrap;
}
.mlp-sk-mc-txt { text-shadow: 1px 1px 0 rgba(0,0,0,.65); }
.mlp-sk-mc-obf { filter: blur(.4px); opacity: .85; }

/* ── Rich effect lines (heal, kill, teleport, potions, sounds, particles, etc.) ── */
.mlp-sk-fx-line {
    display: flex; align-items: center; gap: 7px; margin: 3px 0;
    padding: 4px 8px; background: rgba(255,255,255,.03);
    border-left: 2px solid #52525b; border-radius: 0 3px 3px 0;
    font-family: var(--mlp-font); font-size: .78rem; color: #d4d4d8;
}
.mlp-sk-fx-icon { flex-shrink: 0; font-size: .82rem; }
.mlp-sk-fx-heal, .mlp-sk-fx-health   { border-left-color: #f87171; }
.mlp-sk-fx-feed                       { border-left-color: #fb923c; }
.mlp-sk-fx-kill, .mlp-sk-fx-damage    { border-left-color: #ef4444; }
.mlp-sk-fx-teleport                   { border-left-color: #a78bfa; }
.mlp-sk-fx-potion                     { border-left-color: #34d399; }
.mlp-sk-fx-sound                      { border-left-color: #38bdf8; }
.mlp-sk-fx-particle                   { border-left-color: #f472b6; }
.mlp-sk-fx-lightning                  { border-left-color: #facc15; }
.mlp-sk-fx-clear, .mlp-sk-fx-close    { border-left-color: #9ca3af; }
.mlp-sk-fx-exec                       { border-left-color: #60a5fa; }
.mlp-sk-fx-drop                       { border-left-color: #d4a373; }
.mlp-sk-fx-sign                       { border-left-color: #a8a29e; }
.mlp-sk-fx-scoreboard                 { border-left-color: #818cf8; }

/* ── Minecraft-style sidebar scoreboard widget ─────────────────────────── */
.mlp-sk-sb-wrap {
    display: inline-block; margin: 5px 0 4px;
    background: rgba(0,0,0,.55); border: 1px solid #818cf8;
    border-radius: 4px; overflow: hidden; min-width: 160px; max-width: 260px;
}
.mlp-sk-sb-header {
    padding: 4px 10px; background: #818cf8; color: #fff;
    font-size: .72rem; font-weight: 700; text-align: center;
    letter-spacing: .04em; text-shadow: 1px 1px 0 rgba(0,0,0,.5);
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.mlp-sk-sb-rows { padding: 3px 0; }
.mlp-sk-sb-row {
    display: flex; align-items: center; justify-content: space-between;
    padding: 2px 10px; gap: 16px;
    font-size: .72rem; font-family: 'Minecraft', var(--mlp-font);
}
.mlp-sk-sb-row:nth-child(odd) { background: rgba(255,255,255,.03); }
.mlp-sk-sb-row-label { color: #e4e4e7; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.mlp-sk-sb-spacer { height: 4px; }
.mlp-sk-sb-target {
    padding: 2px 10px; font-size: .6rem; color: #52525b;
    border-top: 1px solid #2a2a2a; text-align: right;
    letter-spacing: .04em; text-transform: uppercase;
}

/* ── Live Scoreboard HUD (persistent right-side overlay while joined) ───
   Anchored to the output panel itself (just below its button row), not to the
   whole editor overlay -- pinning it here (instead of vertically centring on
   the full dialog) is what stops it from ever drifting up over the buttons. */
#mlp-sk-live-sb {
    display: none; position: absolute; right: 14px; top: 42px;
    z-index: 20; pointer-events: none; user-select: none;
}
#mlp-sk-live-sb.mlp-sk-livesb-on { display: block; }
.mlp-sk-livesb-inner {
    background: rgba(0,0,0,.72); border-radius: 1px;
    min-width: 130px; max-width: 200px;
    box-shadow: 3px 3px 0 rgba(0,0,0,.6), inset 0 0 0 1px rgba(255,255,255,.05);
}
.mlp-sk-livesb-title {
    background: rgba(0,0,0,.55); text-align: center; padding: 3px 10px;
    font-family: 'Minecraft', var(--mlp-font); font-size: .68rem; font-weight: 700;
    border-bottom: 1px solid rgba(255,255,255,.07);
    text-shadow: 2px 2px 0 #000; white-space: nowrap;
    overflow: hidden; text-overflow: ellipsis;
}
.mlp-sk-livesb-row {
    padding: 1px 10px; font-family: 'Minecraft', var(--mlp-font);
    font-size: .65rem; line-height: 1.7; text-shadow: 2px 2px 0 #000;
}
.mlp-sk-livesb-row.mlp-sk-livesb-changed {
    animation: mlp-livesb-flash .75s ease-out forwards;
}
@keyframes mlp-livesb-flash {
    0%   { background: rgba(255,255,80,.25); }
    100% { background: transparent; }
}
.mlp-sk-livesb-spacer { height: 4px; }

/* ── Inline chest-GUI preview (rendered under a command's output in the console) ── */
.mlp-sk-gui-window {
    display: inline-block; margin: 6px 0 4px; padding: 8px;
    background: #1c1c1c; border: 1px solid var(--mlp-border); border-radius: 6px;
}
.mlp-sk-gui-titlebar {
    font-size: .68rem; font-weight: 700; color: var(--mlp-text-muted);
    text-transform: uppercase; letter-spacing: .05em; margin-bottom: 6px;
}
.mlp-sk-gui-grid { display: grid; gap: 3px; }
.mlp-sk-gui-slot {
    width: 32px; height: 32px; background: #0a0a0a;
    border: 1px solid #2a2a2a; border-radius: 3px; position: relative;
    display: flex; align-items: center; justify-content: center;
}
.mlp-sk-slot-filled { border-color: #3a3a3a; background: #151515; cursor: pointer; }
.mlp-sk-slot-filled:hover { border-color: #22c55e; background: #1a1a1a; }
.mlp-sk-gui-slot-icon { width: 24px; height: 24px; image-rendering: pixelated; pointer-events: none; }
.mlp-sk-gui-slot-badge {
    width: 22px; height: 22px; border-radius: 3px; color: #fff;
    font-size: .55rem; font-weight: 700; display: flex; align-items: center; justify-content: center;
}
.mlp-sk-gui-slot-tooltip {
    position: fixed; background: #000; color: #fff; font-size: .6rem; padding: 4px 6px; border-radius: 3px;
    white-space: nowrap; opacity: 0; pointer-events: none; transition: opacity .1s; z-index: 2147483647;
    display: flex; flex-direction: column; align-items: center; gap: 1px; text-align: center;
    max-width: 220px; white-space: normal;
}
.mlp-sk-gui-slot-tooltip.mlp-sk-tt-visible { opacity: 1; }
.mlp-sk-tt-name { font-weight: 700; }
.mlp-sk-tt-lore { color: #a3a3a3; font-style: italic; font-size: .95em; }
.mlp-sk-tt-slot { color: #6b7280; font-size: .85em; }

/* ── Player inventory preview ──────────────────────────────────── */
.mlp-sk-inv-window {
    display: inline-block; margin: 6px 0 4px; padding: 10px 12px;
    background: #1c1c1c; border: 1px solid var(--mlp-border); border-radius: 6px;
}
.mlp-sk-inv-titlebar {
    font-size: .68rem; font-weight: 700; color: var(--mlp-text-muted);
    text-transform: uppercase; letter-spacing: .05em; margin-bottom: 8px;
}
.mlp-sk-inv-body { display: flex; gap: 6px; align-items: flex-start; }
.mlp-sk-inv-armor { display: flex; flex-direction: column; gap: 3px; }
.mlp-sk-inv-armor-label {
    font-size: .52rem; font-weight: 700; color: #444;
    text-transform: uppercase; letter-spacing: .06em; margin-bottom: 1px; text-align: center;
}
.mlp-sk-inv-right { display: flex; flex-direction: column; gap: 3px; }
.mlp-sk-inv-main-grid { display: grid; grid-template-columns: repeat(9, 32px); gap: 3px; }
.mlp-sk-inv-divider { height: 1px; background: #2a2a2a; margin: 3px 0; }
.mlp-sk-inv-hotbar-label {
    font-size: .52rem; font-weight: 700; color: #444;
    text-transform: uppercase; letter-spacing: .06em; margin-bottom: 2px;
}
.mlp-sk-inv-hotbar-grid { display: grid; grid-template-columns: repeat(9, 32px); gap: 3px; }
.mlp-sk-inv-slot {
    width: 32px; height: 32px; background: #0a0a0a;
    border: 1px solid #2a2a2a; border-radius: 3px; position: relative;
    display: flex; align-items: center; justify-content: center;
}
.mlp-sk-inv-slot.filled { border-color: #3a3a3a; background: #151515; }
.mlp-sk-inv-slot.hotbar-active { border-color: #444; }
.mlp-sk-inv-slot-count {
    position: absolute; bottom: 1px; right: 3px;
    font-size: .55rem; font-weight: 700; color: #fff;
    text-shadow: 1px 1px 0 #000; line-height: 1; pointer-events: none;
}
.mlp-sk-inv-slot-tooltip {
    position: fixed; background: #111; border: 1px solid #333; color: #e5e7eb;
    font-size: .6rem; padding: 4px 6px; border-radius: 4px;
    white-space: nowrap; opacity: 0; pointer-events: none;
    transition: opacity .1s; z-index: 2147483647;
    display: flex; flex-direction: column; align-items: center; gap: 1px; text-align: center;
    max-width: 220px; white-space: normal;
}
.mlp-sk-inv-slot-tooltip.mlp-sk-tt-visible { opacity: 1; }
.mlp-sk-inv-slot.filled { cursor: pointer; }
.mlp-sk-inv-slot.filled:hover { border-color: #22c55e; background: #1a1a1a; }
/* interaction hint bar shown on hover */
.mlp-sk-inv-slot.filled::after {
    content: 'L · R'; position: absolute; bottom: 1px; left: 0; right: 0;
    font-size: .38rem; font-weight: 700; color: #4ade80; text-align: center;
    opacity: 0; transition: opacity .1s; pointer-events: none; letter-spacing: .04em;
}
.mlp-sk-inv-slot.filled:hover::after { opacity: 1; }
.mlp-sk-inv-armor-slot-label {
    position: absolute; top: 2px; left: 3px;
    font-size: .42rem; font-weight: 900; color: #3a3a3a;
    text-transform: uppercase; line-height: 1; pointer-events: none;
}

/* ── Status bar ──────────────────────────────────────────── */
#mlp-sk-statusbar {
    display: flex; align-items: center; gap: 10px; padding: 0 14px; height: 24px;
    background: var(--mlp-surface); border-top: 1px solid var(--mlp-border);
    flex-shrink: 0; font-size: .62rem; color: var(--mlp-text-muted); overflow: hidden;
}
#mlp-sk-status-lang { display: inline-flex; align-items: center; gap: 4px; color: #4ade80; font-weight: 600; }
#mlp-sk-status-msg  { flex: 1; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
#mlp-sk-status-pos  { white-space: nowrap; }
#mlp-sk-status-save { white-space: nowrap; font-style: italic; }
#mlp-sk-refresh-dict-btn {
    white-space: nowrap; background: transparent; border: none; color: var(--mlp-text-muted);
    font-size: .62rem; cursor: pointer; padding: 0 2px; opacity: .8;
}
#mlp-sk-refresh-dict-btn:hover { opacity: 1; color: #4ade80; }
#mlp-sk-refresh-dict-btn:disabled { opacity: .5; cursor: default; }

/* ── Toast ───────────────────────────────────────────────── */
#mlp-sk-toast {
    position: fixed; bottom: 22px; right: 22px; z-index: 2147483647;
    background: var(--mlp-surface); border: 1px solid var(--mlp-border);
    border-radius: 8px; padding: 10px 14px; font-size: .78rem; font-weight: 600;
    color: var(--mlp-text); box-shadow: 0 6px 24px rgba(0,0,0,.4);
    opacity: 0; transform: translateY(8px);
    transition: opacity .22s, transform .22s; pointer-events: none; font-family: var(--mlp-font);
}
#mlp-sk-toast.mlp-sk-show { opacity: 1; transform: translateY(0); }
#mlp-sk-toast.mlp-sk-err  { border-color: #f87171; }
#mlp-sk-toast.mlp-sk-succ { border-color: #34d399; }

/* ── Splash screen ───────────────────────────────────────── */
@keyframes mlp-sk-logo-in  { 0%{opacity:0;transform:scale(.45)} 70%{opacity:1;transform:scale(1.06)} 100%{opacity:1;transform:scale(1)} }
@keyframes mlp-sk-text-in  { 0%{opacity:0;transform:translateY(10px)} 100%{opacity:1;transform:translateY(0)} }
@keyframes mlp-sk-dot-anim { 0%,80%,100%{opacity:.2;transform:scale(.7)} 40%{opacity:1;transform:scale(1)} }
@keyframes mlp-sk-ring     { 0%{transform:scale(.9);opacity:.5} 50%{transform:scale(1.15);opacity:.15} 100%{transform:scale(.9);opacity:.5} }
#mlp-sk-splash {
    position: absolute; inset: 0; z-index: 9999;
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    gap: 0; background: #0e0e0e; transition: opacity .35s ease, transform .35s ease;
}
#mlp-sk-splash.mlp-sk-splash-out { opacity: 0 !important; transform: scale(1.04); pointer-events: none !important; }
#mlp-sk-splash-ring {
    position: absolute; width: 110px; height: 110px; border-radius: 50%;
    border: 1.5px solid rgba(34,197,94,.35);
    animation: mlp-sk-ring 2s ease-in-out infinite; pointer-events: none;
}
#mlp-sk-splash-logo { animation: mlp-sk-logo-in .6s cubic-bezier(.34,1.56,.64,1) both; position: relative; z-index: 1; }
#mlp-sk-splash-title { margin-top: 22px; font-size: 1.45rem; font-weight: 800; color: #f0f0f0; letter-spacing: .04em; animation: mlp-sk-text-in .45s ease .35s both; }
#mlp-sk-splash-title span { color: #22c55e; }
#mlp-sk-splash-sub { margin-top: 6px; font-size: .7rem; font-weight: 600; color: #555; letter-spacing: .1em; text-transform: uppercase; animation: mlp-sk-text-in .45s ease .5s both; }
#mlp-sk-splash-dots { margin-top: 32px; display: flex; gap: 7px; animation: mlp-sk-text-in .4s ease .65s both; }
.mlp-sk-splash-dot { width: 7px; height: 7px; border-radius: 50%; background: #22c55e; animation: mlp-sk-dot-anim 1.1s ease-in-out infinite; }
.mlp-sk-splash-dot:nth-child(2) { animation-delay: .18s; background: #4ade80; }
.mlp-sk-splash-dot:nth-child(3) { animation-delay: .36s; background: #86efac; }

@keyframes mlp-sk-spin { to { transform: rotate(360deg); } }
.mlp-sk-spinner {
    width: 12px; height: 12px; border: 2px solid rgba(255,255,255,.3);
    border-top-color: #fff; border-radius: 50%;
    animation: mlp-sk-spin .7s linear infinite; display: inline-block; flex-shrink: 0;
}

/* ── Mobile sidebar toggle ──────────────────────────────────── */
#mlp-sk-sidebar-toggle {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 40px; height: 40px;
    background: transparent;
    border: none;
    color: #fff;
    cursor: pointer;
    border-radius: 5px;
    flex-shrink: 0;
    transition: background .12s;
    margin: 0 2px;
    padding: 0;
}
#mlp-sk-sidebar-toggle:hover { background: rgba(0,0,0,.18); }
#mlp-sk-sidebar-toggle svg { display: block; stroke: #fff; pointer-events: none; }
@media (min-width: 701px) { #mlp-sk-sidebar-toggle { display: none !important; } }

#mlp-sk-sidebar-close {
    display: none;
    align-items: center;
    gap: 6px;
    padding: 0 14px;
    height: 38px;
    background: rgba(0,0,0,.2);
    border: none;
    border-bottom: 1px solid var(--mlp-border);
    color: var(--mlp-text-muted, #888);
    font-family: inherit;
    font-size: .73rem;
    font-weight: 600;
    cursor: pointer;
    width: 100%;
    text-align: left;
    flex-shrink: 0;
}
#mlp-sk-sidebar-close:hover { color: #fff; }
#mlp-sk-sidebar-mob-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,.55);
    z-index: 9998;
}

/* ── Mobile responsive ──────────────────────────────────────── */
@media (max-width: 700px) {
    #mlp-sk-sidebar-toggle { display: inline-flex !important; align-items: center; justify-content: center; color: #fff !important; }
    #mlp-sk-sidebar-toggle svg { display: block !important; stroke: #fff !important; }
    #mlp-sk-sidebar-close { display: flex !important; }

    #mlp-sk-topbar { padding: 0; gap: 0; }
    #mlp-sk-brand  { min-width: 0; padding: 0 10px; font-size: .78rem; gap: 6px; }
    #mlp-sk-title  { display: none; }
    #mlp-sk-back   { padding: 0 8px; font-size: 0; gap: 0; }
    .mlp-sk-btn    { padding: 6px 10px; font-size: .78rem; gap: 4px; }

    #mlp-sk-sidebar {
        position: fixed;
        top: 0; left: 0; bottom: 0;
        z-index: 9999;
        width: 240px;
        transform: translateX(-100%);
        transition: transform .22s cubic-bezier(.4,0,.2,1);
        box-shadow: 4px 0 32px rgba(0,0,0,.55);
    }
    #mlp-sk-sidebar.mlp-sk-sidebar-open { transform: translateX(0); }
    #mlp-sk-sidebar-mob-overlay.mlp-sk-sidebar-open { display: block; }

    #mlp-sk-main { flex-direction: column; }
    #mlp-sk-editor-wrap { flex: 0 0 55vw; min-height: 180px; }

    #mlp-sk-statusbar { display: none; }
    #mlp-sk-tabbar    { padding: 0 6px; overflow-x: auto; }

    .mlp-sk-sidebar-action { padding: 11px 14px; font-size: .8rem; }
    .mlp-sk-sidebar-file   { padding: 10px 14px; font-size: .75rem; }

    #mlp-sk-chat-sidebar {
        left: 0; right: 0; top: 0; bottom: 0;
        width: 100%; max-width: 100%;
        border-radius: 0;
        transform: translateY(100%);
        transition: transform .25s cubic-bezier(.4,0,.2,1);
    }
    #mlp-sk-chat-sidebar.mlp-sk-chat-open { transform: translateY(0); }
}

@media (max-width: 480px) {
    #mlp-sk-brand       { display: none; }
    #mlp-sk-newdir-btn  { display: none; }
    .mlp-sk-btn         { padding: 6px 8px; }
}

/* ── AI Chat Sidebar ─────────────────────────────────────── */
#mlp-sk-chat-sidebar {
    position: fixed; top: 56px; right: 12px; bottom: 20px; width: 360px;
    max-width: calc(96vw - 12px); z-index: 2147483647;
    background: var(--mlp-bg); border: 1px solid var(--mlp-border);
    border-radius: 10px; display: flex; flex-direction: column;
    font-family: var(--mlp-font); transform: translateX(400px);
    transition: transform 0.25s cubic-bezier(0.4,0,0.2,1);
    box-shadow: -4px 8px 40px rgba(0,0,0,.55), 0 0 0 1px rgba(34,197,94,.12), -8px 0 40px rgba(34,197,94,.1);
    overflow: hidden;
}
#mlp-sk-chat-sidebar.mlp-sk-chat-open { transform: translateX(0); }
#mlp-sk-chat-header {
    display: flex; align-items: center; justify-content: space-between;
    padding: 12px 14px; background: var(--mlp-surface);
    border-bottom: 1px solid var(--mlp-border); flex-shrink: 0;
}
#mlp-sk-chat-title { font-size: .83rem; font-weight: 700; color: var(--mlp-text); }
#mlp-sk-chat-close {
    background: none; border: none; color: var(--mlp-text-muted); cursor: pointer;
    padding: 4px; display: flex; align-items: center; transition: color .15s;
}
#mlp-sk-chat-close:hover { color: var(--mlp-text); }
#mlp-sk-chat-messages {
    flex: 1; overflow-y: auto; padding: 12px;
    display: flex; flex-direction: column; gap: 10px;
}
.mlp-sk-chat-msg { padding: 8px 10px; border-radius: 6px; font-size: .75rem; line-height: 1.5; max-width: 95%; word-wrap: break-word; }
.mlp-sk-chat-msg.user { background: #1e3a8a; color: #bfdbfe; align-self: flex-end; margin-left: auto; }
.mlp-sk-chat-msg.assistant { background: #1f2937; color: #d4d4d4; align-self: flex-start; }
.mlp-sk-chat-empty { display: flex; align-items: center; justify-content: center; height: 100%; color: var(--mlp-text-muted); font-size: .73rem; text-align: center; padding: 20px; }
#mlp-sk-chat-input-area {
    display: flex; flex-direction: column; gap: 8px; padding: 10px;
    background: var(--mlp-surface); border-top: 1px solid var(--mlp-border); flex-shrink: 0;
}
#mlp-sk-chat-input {
    width: 100%; padding: 8px; background: rgba(0,0,0,.3);
    border: 1px solid var(--mlp-border); border-radius: 4px;
    color: var(--mlp-text); font-family: inherit; font-size: .75rem;
    resize: none; max-height: 80px; transition: border-color .15s; box-sizing: border-box;
}
#mlp-sk-chat-input:focus { outline: none; border-color: #22c55e; }
#mlp-sk-chat-send {
    align-self: flex-end; padding: 5px 12px; background: #16a34a; color: #fff;
    border: none; border-radius: 4px; cursor: pointer;
    font-size: .73rem; font-weight: 600; transition: opacity .15s;
}
#mlp-sk-chat-send:hover:not(:disabled) { opacity: .88; }
#mlp-sk-chat-send:disabled { opacity: .5; cursor: not-allowed; }
.mlp-sk-chat-msg.assistant .mlp-sk-md-h2 { display: block; font-size: .85rem; font-weight: 700; color: #93c5fd; margin: 8px 0 3px; padding-bottom: 3px; border-bottom: 1px solid #2a3a4a; }
.mlp-sk-chat-msg.assistant .mlp-sk-md-h3 { display: block; font-size: .78rem; font-weight: 700; color: #a5b4fc; margin: 6px 0 2px; }
.mlp-sk-chat-msg.assistant .mlp-sk-md-code { font-family: var(--mlp-font); font-size: .72rem; background: rgba(0,0,0,.35); border: 1px solid #2a2a2a; border-radius: 3px; padding: 0 4px; color: #fbbf24; }
.mlp-sk-chat-msg.assistant strong { color: #f0f0f0; font-weight: 700; }
.mlp-sk-chat-msg.assistant em { color: #d1d5db; font-style: italic; }
.mlp-sk-chat-code-wrap { margin: 6px 0 0; border-radius: 6px; overflow: hidden; border: 1px solid #2a2a2a; background: #0d0d0d; max-width: 100%; }
.mlp-sk-chat-code-header { display: flex; align-items: center; justify-content: space-between; padding: 4px 10px; background: #1a1a1a; border-bottom: 1px solid #2a2a2a; }
.mlp-sk-chat-code-lang { font-size: .62rem; font-weight: 700; color: #4ade80; letter-spacing: .06em; text-transform: uppercase; }
.mlp-sk-chat-code-actions { display: flex; gap: 5px; }
.mlp-sk-chat-code-apply, .mlp-sk-chat-code-copy { display: inline-flex; align-items: center; gap: 4px; padding: 2px 8px; border-radius: 4px; font-family: inherit; font-size: .65rem; font-weight: 700; cursor: pointer; border: 1px solid transparent; transition: opacity .15s, background .15s; }
.mlp-sk-chat-code-apply { background: #16a34a; color: #fff; }
.mlp-sk-chat-code-apply:hover { opacity: .85; }
.mlp-sk-chat-code-apply.mlp-sk-applied { background: #1d4ed8; }
.mlp-sk-chat-code-copy { background: transparent; border-color: #3a3a3a; color: #888; }
.mlp-sk-chat-code-copy:hover { color: #d4d4d4; border-color: #555; }
.mlp-sk-chat-code-pre { margin: 0; padding: 10px 12px; overflow-x: auto; font-family: var(--mlp-font); font-size: .73rem; line-height: 1.6; color: #d4d4d4; white-space: pre; background: transparent; }
.mlp-sk-chat-undo-btn { display: inline-flex; align-items: center; gap: 4px; margin-top: 4px; padding: 2px 8px; background: transparent; border: 1px solid #3a3a3a; border-radius: 4px; color: #f59e0b; font-family: inherit; font-size: .65rem; font-weight: 700; cursor: pointer; transition: opacity .15s; }
.mlp-sk-chat-undo-btn:hover { opacity: .8; }
.mlp-sk-thinking-bubble { display: flex; align-items: center; gap: 10px; padding: 10px 14px; background: #1f2937; border-radius: 6px; border: 1px solid rgba(74,222,128,.15); align-self: flex-start; max-width: 95%; box-shadow: 0 0 12px rgba(74,222,128,.07); }
.mlp-sk-thinking-label { font-size: .68rem; color: #6b7280; font-style: italic; white-space: nowrap; }
@keyframes mlp-sk-arc-spin { to { transform: rotate(360deg); } }
.mlp-sk-arc-track { opacity: .12; }
.mlp-sk-arc-spinner { animation: mlp-sk-arc-spin .85s linear infinite; transform-origin: 14px 14px; stroke-linecap: round; }
#mlp-sk-chat-overlay {
    position: fixed; inset: 0; background: rgba(0,0,0,.3); z-index: 2147483647;
    opacity: 0; pointer-events: none; transition: opacity 0.25s cubic-bezier(0.4,0,0.2,1);
}
#mlp-sk-chat-overlay.mlp-sk-chat-open { opacity: 1; pointer-events: auto; }
html.mlp-sk-editor-active #mlpChatToggle,
html.mlp-sk-editor-active #mlpChatSidebar { display: none !important; }

/* ── Addon Panel ─────────────────────────────────────────── */
#mlp-sk-addon-panel {
    position: fixed; top: 56px; left: 12px; bottom: 20px; width: 300px;
    max-width: calc(96vw - 12px); z-index: 2147483647;
    background: var(--mlp-bg); border: 1px solid var(--mlp-border);
    border-radius: 10px; display: flex; flex-direction: column;
    font-family: var(--mlp-font); transform: translateX(-340px);
    transition: transform 0.25s cubic-bezier(0.4,0,0.2,1);
    box-shadow: 4px 8px 40px rgba(0,0,0,.55), 0 0 0 1px rgba(34,197,94,.1), 8px 0 40px rgba(34,197,94,.08);
    overflow: hidden;
}
#mlp-sk-addon-panel.mlp-sk-addon-open { transform: translateX(0); }
#mlp-sk-addon-header { display: flex; align-items: center; justify-content: space-between; padding: 12px 14px; background: var(--mlp-surface); border-bottom: 1px solid var(--mlp-border); flex-shrink: 0; }
#mlp-sk-addon-title { font-size: .83rem; font-weight: 700; color: var(--mlp-text); display: flex; align-items: center; gap: 6px; }
#mlp-sk-addon-close { background: none; border: none; color: var(--mlp-text-muted); cursor: pointer; padding: 4px; display: flex; align-items: center; transition: color .15s; }
#mlp-sk-addon-close:hover { color: var(--mlp-text); }
#mlp-sk-addon-note { padding: 8px 12px; font-size: .65rem; color: #555; border-bottom: 1px solid var(--mlp-border); flex-shrink: 0; line-height: 1.4; }
#mlp-sk-addon-list { flex: 1; overflow-y: auto; padding: 8px; display: flex; flex-direction: column; gap: 4px; }
#mlp-sk-addon-list::-webkit-scrollbar { width: 4px; }
#mlp-sk-addon-list::-webkit-scrollbar-thumb { background: #2a2a2a; border-radius: 2px; }
.mlp-sk-addon-item { display: flex; align-items: center; gap: 8px; padding: 10px 10px; border-radius: 6px; background: rgba(255,255,255,.03); border: 1px solid var(--mlp-border); transition: border-color .15s, background .15s; }
.mlp-sk-addon-item:hover { border-color: #3a3a3a; background: rgba(255,255,255,.05); }
.mlp-sk-addon-info { flex: 1; min-width: 0; }
.mlp-sk-addon-name { font-size: .75rem; font-weight: 700; color: var(--mlp-text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.mlp-sk-addon-author { font-size: .62rem; color: #555; margin-top: 1px; }
.mlp-sk-addon-desc { font-size: .65rem; color: #666; margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.mlp-sk-addon-btn { padding: 4px 10px; border-radius: 4px; font-family: inherit; font-size: .68rem; font-weight: 700; cursor: pointer; border: 1px solid #3b82f6; color: #60a5fa; background: transparent; white-space: nowrap; flex-shrink: 0; transition: opacity .15s, background .15s; }
.mlp-sk-addon-btn:hover { background: rgba(59,130,246,.12); }
.mlp-sk-addon-btn.installed { border-color: #ef4444; color: #f87171; }
.mlp-sk-addon-btn.installed:hover { background: rgba(239,68,68,.1); }

/* ── Snippets dropdown ────────────────────────────────────── */
#mlp-sk-snippets-panel {
    position: fixed; top: 83px; left: 0; right: 0; z-index: 2147483647;
    background: var(--mlp-surface); border-bottom: 1px solid var(--mlp-border);
    max-height: 0; overflow: hidden;
    transition: max-height 0.22s cubic-bezier(0.4,0,0.2,1);
    box-shadow: 0 8px 24px rgba(0,0,0,.45);
}
#mlp-sk-snippets-panel.mlp-sk-snippets-open { max-height: 200px; overflow-y: auto; }
#mlp-sk-snippets-list { display: flex; flex-wrap: wrap; gap: 6px; padding: 10px 14px 12px; }
.mlp-sk-snippet-item {
    background: transparent; border: 1px solid var(--mlp-border);
    border-radius: 5px; color: var(--mlp-text-muted); font-family: inherit;
    font-size: .72rem; padding: 4px 10px; cursor: pointer;
    transition: border-color .15s, color .15s, background .15s; white-space: nowrap;
}
.mlp-sk-snippet-item:hover { border-color: #22c55e; color: #4ade80; background: rgba(34,197,94,.06); }

/* ── Server join / leave ─────────────────────────────────── */
#mlp-sk-join-btn {
    display: inline-flex; align-items: center; gap: 5px; padding: 2px 9px;
    border-radius: 4px; font-family: inherit; font-size: .67rem; font-weight: 700;
    cursor: pointer; border: 1px solid #22c55e; color: #4ade80;
    background: rgba(34,197,94,.1); white-space: nowrap; transition: background .12s;
}
#mlp-sk-join-btn:hover { background: rgba(34,197,94,.22); }
#mlp-sk-leave-btn {
    display: inline-flex; align-items: center; gap: 5px; padding: 2px 9px;
    border-radius: 4px; font-family: inherit; font-size: .67rem; font-weight: 700;
    cursor: pointer; border: 1px solid #ef4444; color: #f87171;
    background: rgba(239,68,68,.08); white-space: nowrap; transition: background .12s;
}
#mlp-sk-leave-btn:hover { background: rgba(239,68,68,.18); }

/* ── Minecraft server chat bar ───────────────────────────── */

/* ── Permissions panel ───────────────────────────────────── */
#mlp-sk-perms-btn {
    display: inline-flex; align-items: center; gap: 5px; padding: 2px 9px;
    border-radius: 4px; font-family: inherit; font-size: .67rem; font-weight: 700;
    cursor: pointer; border: 1px solid #a855f7; color: #c084fc;
    background: rgba(168,85,247,.09); white-space: nowrap; transition: background .12s;
}
#mlp-sk-perms-btn:hover { background: rgba(168,85,247,.2); }
#mlp-sk-perms-btn.mlp-sk-btn-shown { display: inline-flex; }

#mlp-sk-rejoin-btn {
    display: inline-flex; align-items: center; gap: 5px; padding: 2px 9px;
    border-radius: 4px; font-family: inherit; font-size: .67rem; font-weight: 700;
    cursor: pointer; border: 1px solid #22c55e; color: #4ade80;
    background: rgba(34,197,94,.09); white-space: nowrap; transition: background .12s;
}
#mlp-sk-rejoin-btn:hover { background: rgba(34,197,94,.2); }
#mlp-sk-rejoin-btn:active { background: rgba(34,197,94,.32); }

    #mlp-sk-mcview-btn {
      display: inline-flex; align-items: center; gap: 5px; padding: 2px 9px;
      border-radius: 4px; font-family: inherit; font-size: .67rem; font-weight: 700;
      cursor: pointer; border: 1px solid #eab308; color: #facc15;
      background: rgba(234,179,8,.09); white-space: nowrap; transition: background .12s;
    }
    #mlp-sk-mcview-btn:hover { background: rgba(234,179,8,.2); }
    #mlp-sk-mcview-btn.mlp-sk-btn-shown { display: inline-flex; }

#mlp-sk-perms-panel {
    display: none; position: fixed; inset: 0; z-index: 2147483647;
    background: rgba(0,0,0,.6); align-items: center; justify-content: center;
}
#mlp-sk-perms-panel.mlp-sk-panel-open { display: flex; }
#mlp-sk-perms-box {
    background: #181818; border: 1px solid rgba(168,85,247,.4);
    border-radius: 10px; padding: 20px 24px 18px; min-width: 340px; max-width: 430px; width: 100%;
    box-shadow: 0 8px 40px rgba(0,0,0,.75), 0 0 0 1px rgba(168,85,247,.12);
    font-family: var(--mlp-font); display: flex; flex-direction: column; gap: 12px;
}
#mlp-sk-perms-box h3 {
    margin: 0; font-size: .86rem; font-weight: 700; color: #f0f0f0;
    display: flex; align-items: center; gap: 7px;
}
#mlp-sk-perms-box h3 small {
    font-size: .65rem; font-weight: 400; color: #888; margin-left: auto;
}
#mlp-sk-perms-player-label {
    font-size: .7rem; color: #c084fc; margin-bottom: -4px;
    display: flex; align-items: center; gap: 6px;
}
#mlp-sk-perms-list {
    display: flex; flex-direction: column; gap: 4px;
    max-height: 230px; overflow-y: auto;
    scrollbar-width: thin; scrollbar-color: #a855f744 transparent;
}
#mlp-sk-perms-list::-webkit-scrollbar { width: 4px; }
#mlp-sk-perms-list::-webkit-scrollbar-thumb { background: #a855f755; border-radius: 4px; }
.mlp-sk-perm-row {
    display: flex; align-items: center; gap: 8px;
    background: rgba(168,85,247,.07); border: 1px solid rgba(168,85,247,.18);
    border-radius: 5px; padding: 5px 8px 5px 10px;
    font-size: .74rem; color: #ddd; font-family: var(--mlp-font);
}
.mlp-sk-perm-row code {
    flex: 1; font-family: inherit; color: #c084fc; word-break: break-all;
    font-size: .73rem;
}
.mlp-sk-perm-del {
    flex-shrink: 0; background: none; border: 1px solid #ef444455; color: #f87171;
    border-radius: 4px; padding: 2px 7px; font-size: .64rem; font-weight: 700;
    cursor: pointer; transition: background .12s; font-family: inherit;
}
.mlp-sk-perm-del:hover { background: rgba(239,68,68,.18); }
#mlp-sk-perms-empty {
    font-size: .72rem; color: #666; text-align: center; padding: 14px 0;
    font-style: italic;
}
.mlp-sk-perms-add-row {
    display: flex; gap: 7px; align-items: center;
}
#mlp-sk-perms-add-input {
    flex: 1; background: #0a0a0a; border: 1px solid #a855f733;
    border-radius: 5px; color: #f0f0f0; font-family: inherit; font-size: .78rem;
    padding: 6px 9px; outline: none; transition: border-color .15s;
    box-sizing: border-box;
}
#mlp-sk-perms-add-input:focus { border-color: #a855f7; }
#mlp-sk-perms-add-input::placeholder { color: #555; }
#mlp-sk-perms-add-btn {
    flex-shrink: 0; background: #7c3aed; color: #fff; border: none;
    border-radius: 5px; font-family: inherit; font-size: .72rem; font-weight: 700;
    padding: 6px 13px; cursor: pointer; transition: opacity .12s; white-space: nowrap;
}
#mlp-sk-perms-add-btn:hover { opacity: .85; }
.mlp-sk-perms-footer {
    display: flex; justify-content: space-between; align-items: center; margin-top: -2px;
}
.mlp-sk-perms-footer button {
    padding: 6px 14px; border-radius: 5px; font-family: inherit;
    font-size: .74rem; font-weight: 700; cursor: pointer; border: none; transition: opacity .15s;
}
#mlp-sk-perms-clear-btn { background: rgba(239,68,68,.12); color: #f87171; border: 1px solid #ef444433 !important; }
#mlp-sk-perms-clear-btn:hover { opacity: .8; }
#mlp-sk-perms-close-btn { background: rgba(255,255,255,.1); color: #ccc; }
#mlp-sk-perms-close-btn:hover { opacity: .8; }

/* ── "View on Minecraft" live preview panel — embedded in output ── */
    #mlp-sk-mcview-panel {
      display: none; flex-direction: column; flex: 1; min-height: 0; overflow: hidden;
    }
    #mlp-sk-mcview-panel.mlp-sk-panel-open { display: flex; }
    #mlp-sk-mcview-box {
      flex: 1; min-height: 0;
      background: #000; border-radius: 0; overflow: hidden;
      border: none;
      box-shadow: none;
      display: flex; flex-direction: column; font-family: var(--mlp-font);
    }
    #mlp-sk-mcview-topbar {
      display: flex; align-items: center; justify-content: space-between;
      padding: 6px 12px; background: #141414; border-bottom: 1px solid rgba(234,179,8,.25);
      flex-shrink: 0;
    }
    #mlp-sk-mcview-title { display: flex; align-items: center; gap: 7px; font-size: .78rem; font-weight: 700; color: #f0f0f0; }
    #mlp-sk-mcview-hint { font-size: .62rem; font-weight: 500; color: #777; }
    #mlp-sk-mcview-actions { display: flex; align-items: center; gap: 6px; }
    #mlp-sk-mcview-inv-btn {
      background: none; border: 1px solid #3a3a3a; color: #ccc; border-radius: 4px;
      height: 22px; padding: 0 8px; cursor: pointer; font-size: .64rem; font-weight: 700;
      display: flex; align-items: center; gap: 4px; transition: all .12s; font-family: var(--mlp-font);
    }
    #mlp-sk-mcview-inv-btn:hover { border-color: #facc15; color: #facc15; }
    #mlp-sk-mcview-close {
      background: none; border: 1px solid #3a3a3a; color: #aaa; border-radius: 4px;
      width: 22px; height: 22px; cursor: pointer; font-size: .7rem; line-height: 1;
      display: flex; align-items: center; justify-content: center; transition: all .12s;
    }
    #mlp-sk-mcview-close:hover { border-color: #ef4444; color: #f87171; }
    #mlp-sk-mcview-world {
      /* EaglercraftX's own menu buttons/text are canvas-drawn and can visually clip or vanish
         if the box they render into gets too small (it inherits whatever height the parent
         page's layout leaves it, which can shrink a lot on some themes/screen sizes) -- so we
         guarantee it a floor big enough for the full vanilla menu layout to fit and render. */
      min-height: 480px; min-width: 640px;
      position: relative; flex: 1; overflow: hidden; cursor: crosshair;
      background-image: url('data:image/jpeg;base64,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');
      background-size: 145% auto; background-position: 50% 42%; background-repeat: no-repeat;
      user-select: none;
    }
    /* The background photo above already depicts sky, sun, clouds and grass, so the
       old flat CSS-drawn sun/clouds/ground layers are hidden -- kept in the DOM (harmless)
       in case a future tweak wants to composite extra effects over the real backdrop. */
    #mlp-sk-mcview-sun, #mlp-sk-mcview-clouds, #mlp-sk-mcview-ground { display: none; }
    /* Walking bob -- a subtle up/down sway applied to the arm and crosshair while W/A/S/D
       is held, so moving through the (still-flat) backdrop reads as actual footsteps. */
    @keyframes mlp-sk-mcv-walkbob {
      0%, 100% { transform: translateY(0); }
      50%      { transform: translateY(3px); }
    }
    #mlp-sk-mcview-crosshair.mlp-sk-mcv-walking { animation: mlp-sk-mcv-walkbob .32s ease-in-out infinite; }

    /* ── Minecraft first-person arm ────────────────────────────────────────────
       Only visible when the Three.js world has captured the pointer.
       Colours: Steve's default skin — warm tan front face, dark left/right edges.
       Position: lower-right corner, rotated -12° like the real game. */
    #mlp-sk-mcview-arm {
      display: none; position: absolute; bottom: -38px; right: -18px;
      width: 74px; height: 210px; z-index: 5; pointer-events: none;
      transform: rotate(-12deg); transform-origin: bottom right;
      image-rendering: pixelated;
      /* Front face gradient: left shadow, warm tan centre, right shadow */
      background:
        linear-gradient(to right,
          #6B4A28 0%, #6B4A28 10%,
          #C8966C 10%, #C8966C 82%,
          #7A5230 82%, #7A5230 100%);
      border-top: 9px solid #D4AA7D; /* top face highlight */
    }
    /* Item held in hand — centred at the base of the arm */
    #mlp-sk-mcview-arm-item {
      position: absolute; bottom: 4px; left: 50%; transform: translateX(-50%);
      width: 42px; height: 42px; image-rendering: pixelated;
    }
    /* Show arm only when Three.js world is active AND pointer is locked */
    #mlp-sk-mcview-world.mlp-mc3d-active.mlp-mc3d-locked #mlp-sk-mcview-arm { display: block; }
    /* Walkbob also applied to arm — same timing as crosshair */
    #mlp-sk-mcview-arm.mlp-sk-mcv-walking { animation: mlp-sk-mcv-walkbob .32s ease-in-out infinite; }
    /* Swing animation (left-click / break block) */
    @keyframes mlp-mc3d-arm-swing {
      0%   { transform: rotate(-12deg); }
      35%  { transform: rotate(14deg) translateX(-24px) translateY(-28px); }
      100% { transform: rotate(-12deg); }
    }
    /* Use animation (right-click / place block) */
    @keyframes mlp-mc3d-arm-use {
      0%   { transform: rotate(-12deg); }
      35%  { transform: rotate(-28deg) translateY(-10px) scale(0.93); }
      100% { transform: rotate(-12deg); }
    }
    #mlp-sk-mcview-arm.mlp-sk-arm-swing { animation: mlp-mc3d-arm-swing 0.18s ease-out; }
    #mlp-sk-mcview-arm.mlp-sk-arm-use   { animation: mlp-mc3d-arm-use   0.18s ease-out; }
    #mlp-sk-mcview-sun {
      position: absolute; top: 8%; right: 9%; width: 42px; height: 42px; border-radius: 50%;
      background: #fffce0; box-shadow: 0 0 34px 12px rgba(255,255,210,.55); z-index: 1;
    }
    #mlp-sk-mcview-clouds {
      position: absolute; top: 13%; left: 0; width: 100%; height: 40px; z-index: 1; pointer-events: none;
      background:
          radial-gradient(ellipse 42px 13px at 12% 50%, rgba(255,255,255,.88), transparent 70%),
          radial-gradient(ellipse 58px 16px at 42% 35%, rgba(255,255,255,.8), transparent 70%),
          radial-gradient(ellipse 36px 12px at 72% 60%, rgba(255,255,255,.82), transparent 70%),
          radial-gradient(ellipse 30px 10px at 92% 40%, rgba(255,255,255,.75), transparent 70%);
    }
    #mlp-sk-mcview-ground {
      position: absolute; left: 0; right: 0; bottom: 0; height: 30%; z-index: 1; pointer-events: none;
      background:
          repeating-linear-gradient(90deg, rgba(0,0,0,.07) 0 2px, transparent 2px 32px),
          repeating-linear-gradient(0deg, rgba(0,0,0,.06) 0 2px, transparent 2px 32px),
          linear-gradient(#6fae3e, #4a8228);
      border-top: 3px solid #5a9636;
    }
    #mlp-sk-mcview-vignette {
      position: absolute; inset: 0; z-index: 2; pointer-events: none;
      background: radial-gradient(ellipse at center, transparent 52%, rgba(0,0,0,.4) 100%);
    }
    #mlp-sk-mcview-scoreboard {
      position: absolute; top: 50%; right: 12px; transform: translateY(-50%);
      z-index: 3; max-height: 80%; overflow: hidden;
    }

    /* ── 3D world canvas — primary singleplayer renderer ── */
    #mlp-sk-mc3d-canvas {
      position: absolute; inset: 0; width: 100% !important; height: 100% !important;
      z-index: 0; display: none; cursor: crosshair;
    }
    #mlp-sk-mcview-world.mlp-mc3d-active #mlp-sk-mc3d-canvas { display: block; }
    #mlp-sk-mcview-world.mlp-mc3d-active { background: none !important; }
    #mlp-sk-mcview-world.mlp-mc3d-active #mlp-sk-mcview-sun,
    #mlp-sk-mcview-world.mlp-mc3d-active #mlp-sk-mcview-clouds,
    #mlp-sk-mcview-world.mlp-mc3d-active #mlp-sk-mcview-ground { display: none !important; }
    #mlp-sk-mcview-world.mlp-mc3d-locked { cursor: none; }
    /* "Click to look" hint — visible until pointer is locked */
    #mlp-sk-mc3d-hint {
      position: absolute; top: 50%; left: 50%; transform: translate(-50%,-50%);
      background: rgba(0,0,0,.55); color: #fff;
      font-family: 'Minecraft', var(--mlp-font); font-size: .72rem;
      padding: 7px 16px; border-radius: 3px; pointer-events: none;
      z-index: 10; opacity: 0; transition: opacity .25s; white-space: nowrap;
    }
    #mlp-sk-mcview-world.mlp-mc3d-active:not(.mlp-mc3d-locked) #mlp-sk-mc3d-hint { opacity: 1; }
    /* Hearts HUD split: HP row on left, food row on right — Eaglercraft-accurate layout */
    #mlp-sk-mcview-hearts {
      position: absolute; bottom: 53px; left: 50%; transform: translateX(-50%);
      width: 342px; /* same as 9 × 36px hotbar */ display: flex; flex-direction: row;
      align-items: flex-end; justify-content: space-between; z-index: 3; pointer-events: none;
    }
    /* Each icon row has a dark sunken container background — matches Eaglercraft icons.png container texture */
    .mlp-sk-mcv-hpr {
      display: flex; gap: 2px; padding: 1px;
      image-rendering: pixelated;
    }
    .mlp-sk-mcv-hpr-food { flex-direction: row-reverse; /* food icons read right→left like Minecraft */ }
    .mlp-sk-mcv-icon {
      width: 18px; height: 18px; display: inline-block; background-size: 18px 18px;
      background-repeat: no-repeat; background-position: center; image-rendering: pixelated;
      flex-shrink: 0;
    }
    /* ── XP experience bar — Eaglercraft-accurate green bar above the hotbar ── */
    #mlp-sk-mcview-xpbar {
      position: absolute; bottom: 44px; left: 50%; transform: translateX(-50%);
      width: 342px; height: 5px; z-index: 3; pointer-events: none;
      background: #000;
      box-shadow: inset 0 0 0 1px rgba(0,0,0,.7);
      image-rendering: pixelated;
    }
    #mlp-sk-mcview-xpfill {
      height: 100%; width: 0%;
      background: #80ff20;
      box-shadow: 0 0 3px #80ff20, 0 1px 0 rgba(255,255,255,.25);
      transition: width .4s;
      image-rendering: pixelated;
    }
    #mlp-sk-mcview-xplevel {
      position: absolute; bottom: 51px; left: 50%; transform: translateX(-50%);
      font-family: 'Minecraft', var(--mlp-font); font-size: .62rem; color: #80ff20;
      text-shadow: 1px 1px 0 #000, -1px 1px 0 #000, 1px -1px 0 #000, -1px -1px 0 #000;
      z-index: 4; pointer-events: none; display: none; white-space: nowrap; line-height: 1;
    }
        .mlp-sk-mcv-icon-heart-full  { background-image: url("data:image/svg+xml,%3Csvg%20xmlns=%27http://www.w3.org/2000/svg%27%20viewBox=%270%200%209%209%27%20shape-rendering=%27crispEdges%27%3E%3Crect%20fill=%27%233f0000%27%20x=%271%27%20y=%271%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%275%27%20y=%271%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%270%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23ff8888%27%20x=%271%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23ff0000%27%20x=%272%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%273%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23ff8888%27%20x=%274%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23ff0000%27%20x=%275%27%20y=%272%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%277%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%270%27%20y=%273%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23ff8888%27%20x=%271%27%20y=%273%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23ff0000%27%20x=%272%27%20y=%273%27%20width=%275%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%277%27%20y=%273%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%270%27%20y=%274%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23ff0000%27%20x=%271%27%20y=%274%27%20width=%276%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%277%27%20y=%274%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%271%27%20y=%275%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23ff0000%27%20x=%272%27%20y=%275%27%20width=%274%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%276%27%20y=%275%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%272%27%20y=%276%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23ff0000%27%20x=%273%27%20y=%276%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%275%27%20y=%276%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%273%27%20y=%277%27%20width=%272%27%20height=%271%27/%3E%3C/svg%3E"); }
    .mlp-sk-mcv-icon-heart-half  { background-image: url("data:image/svg+xml,%3Csvg%20xmlns=%27http://www.w3.org/2000/svg%27%20viewBox=%270%200%209%209%27%20shape-rendering=%27crispEdges%27%3E%3Crect%20fill=%27%233f0000%27%20x=%271%27%20y=%271%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%275%27%20y=%271%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%270%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23ff8888%27%20x=%271%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23ff0000%27%20x=%272%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%273%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%274%27%20y=%272%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%23606060%27%20x=%276%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%277%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%270%27%20y=%273%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23ff8888%27%20x=%271%27%20y=%273%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23ff0000%27%20x=%272%27%20y=%273%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%274%27%20y=%273%27%20width=%273%27%20height=%271%27/%3E%3Crect%20fill=%27%23404040%27%20x=%277%27%20y=%273%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%270%27%20y=%274%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23ff0000%27%20x=%271%27%20y=%274%27%20width=%273%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%274%27%20y=%274%27%20width=%273%27%20height=%271%27/%3E%3Crect%20fill=%27%23404040%27%20x=%277%27%20y=%274%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%271%27%20y=%275%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23ff0000%27%20x=%272%27%20y=%275%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%274%27%20y=%275%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%276%27%20y=%275%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%272%27%20y=%276%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23ff0000%27%20x=%273%27%20y=%276%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%274%27%20y=%276%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%275%27%20y=%276%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%273%27%20y=%277%27%20width=%272%27%20height=%271%27/%3E%3C/svg%3E"); }
    .mlp-sk-mcv-icon-heart-empty { background-image: url("data:image/svg+xml,%3Csvg%20xmlns=%27http://www.w3.org/2000/svg%27%20viewBox=%270%200%209%209%27%20shape-rendering=%27crispEdges%27%3E%3Crect%20fill=%27%233f0000%27%20x=%271%27%20y=%271%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%275%27%20y=%271%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%270%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%271%27%20y=%272%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%273%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%274%27%20y=%272%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%23606060%27%20x=%276%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%277%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%270%27%20y=%273%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%271%27%20y=%273%27%20width=%276%27%20height=%271%27/%3E%3Crect%20fill=%27%23404040%27%20x=%277%27%20y=%273%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%270%27%20y=%274%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%271%27%20y=%274%27%20width=%276%27%20height=%271%27/%3E%3Crect%20fill=%27%23404040%27%20x=%277%27%20y=%274%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%271%27%20y=%275%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%272%27%20y=%275%27%20width=%274%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%276%27%20y=%275%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%272%27%20y=%276%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%273%27%20y=%276%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%275%27%20y=%276%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%233f0000%27%20x=%273%27%20y=%277%27%20width=%272%27%20height=%271%27/%3E%3C/svg%3E"); }
    .mlp-sk-mcv-icon-food-full   { background-image: url("data:image/svg+xml,%3Csvg%20xmlns=%27http://www.w3.org/2000/svg%27%20viewBox=%270%200%209%209%27%20shape-rendering=%27crispEdges%27%3E%3Crect%20fill=%27%23582800%27%20x=%274%27%20y=%270%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%273%27%20y=%271%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23f8d880%27%20x=%274%27%20y=%271%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23d07828%27%20x=%275%27%20y=%271%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%276%27%20y=%271%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%272%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23f8d880%27%20x=%273%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23d07828%27%20x=%274%27%20y=%272%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%23f0b858%27%20x=%276%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%277%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%271%27%20y=%273%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23f8d880%27%20x=%272%27%20y=%273%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23d07828%27%20x=%273%27%20y=%273%27%20width=%274%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%277%27%20y=%273%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%270%27%20y=%274%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23d07828%27%20x=%271%27%20y=%274%27%20width=%274%27%20height=%271%27/%3E%3Crect%20fill=%27%23a85820%27%20x=%275%27%20y=%274%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%277%27%20y=%274%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%270%27%20y=%275%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23d07828%27%20x=%271%27%20y=%275%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%23a85820%27%20x=%273%27%20y=%275%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%274%27%20y=%275%27%20width=%274%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%271%27%20y=%276%27%20width=%273%27%20height=%271%27/%3E%3Crect%20fill=%27%23d07828%27%20x=%274%27%20y=%276%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%23f8e8c0%27%20x=%276%27%20y=%276%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%277%27%20y=%276%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%273%27%20y=%277%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23d07828%27%20x=%274%27%20y=%277%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%23f8e8c0%27%20x=%276%27%20y=%277%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%277%27%20y=%277%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%274%27%20y=%278%27%20width=%273%27%20height=%271%27/%3E%3C/svg%3E"); }
    .mlp-sk-mcv-icon-food-half   { background-image: url("data:image/svg+xml,%3Csvg%20xmlns=%27http://www.w3.org/2000/svg%27%20viewBox=%270%200%209%209%27%20shape-rendering=%27crispEdges%27%3E%3Crect%20fill=%27%23582800%27%20x=%274%27%20y=%270%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%273%27%20y=%271%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23f8d880%27%20x=%274%27%20y=%271%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23d07828%27%20x=%275%27%20y=%271%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%276%27%20y=%271%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%272%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23f8d880%27%20x=%273%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23d07828%27%20x=%274%27%20y=%272%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%276%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23404040%27%20x=%277%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%271%27%20y=%273%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23f8d880%27%20x=%272%27%20y=%273%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23d07828%27%20x=%273%27%20y=%273%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%275%27%20y=%273%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%23404040%27%20x=%277%27%20y=%273%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%270%27%20y=%274%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23d07828%27%20x=%271%27%20y=%274%27%20width=%273%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%274%27%20y=%274%27%20width=%273%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%277%27%20y=%274%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%270%27%20y=%275%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23d07828%27%20x=%271%27%20y=%275%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%272%27%20y=%275%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%274%27%20y=%275%27%20width=%274%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%271%27%20y=%276%27%20width=%273%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%274%27%20y=%276%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%276%27%20y=%276%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%273%27%20y=%277%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%274%27%20y=%277%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%276%27%20y=%277%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%274%27%20y=%278%27%20width=%273%27%20height=%271%27/%3E%3C/svg%3E"); }
    .mlp-sk-mcv-icon-food-empty  { background-image: url("data:image/svg+xml,%3Csvg%20xmlns=%27http://www.w3.org/2000/svg%27%20viewBox=%270%200%209%209%27%20shape-rendering=%27crispEdges%27%3E%3Crect%20fill=%27%23582800%27%20x=%274%27%20y=%270%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%273%27%20y=%271%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%274%27%20y=%271%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%276%27%20y=%271%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%272%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%273%27%20y=%272%27%20width=%273%27%20height=%271%27/%3E%3Crect%20fill=%27%23606060%27%20x=%276%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23404040%27%20x=%277%27%20y=%272%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%271%27%20y=%273%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%272%27%20y=%273%27%20width=%275%27%20height=%271%27/%3E%3Crect%20fill=%27%23404040%27%20x=%277%27%20y=%273%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%270%27%20y=%274%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%271%27%20y=%274%27%20width=%276%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%277%27%20y=%274%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%270%27%20y=%275%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%271%27%20y=%275%27%20width=%273%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%274%27%20y=%275%27%20width=%274%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%271%27%20y=%276%27%20width=%273%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%274%27%20y=%276%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%23404040%27%20x=%276%27%20y=%276%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%273%27%20y=%277%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23888888%27%20x=%274%27%20y=%277%27%20width=%272%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%276%27%20y=%277%27%20width=%271%27%20height=%271%27/%3E%3Crect%20fill=%27%23582800%27%20x=%274%27%20y=%278%27%20width=%273%27%20height=%271%27/%3E%3C/svg%3E"); }
    #mlp-sk-mcview-chatpanel {
      position: absolute; left: 14px; bottom: 62px; width: min(320px, 46%);
      z-index: 5; display: flex; flex-direction: column; gap: 4px;
    }
    #mlp-sk-mcview-chat {
      display: flex; flex-direction: column; gap: 2px; pointer-events: none;
      font-family: 'Minecraft', var(--mlp-font);
    }
    .mlp-sk-mcv-chatline {
      background: rgba(0,0,0,.5); color: #f0f0f0; font-size: .68rem; line-height: 1.6;
      padding: 3px 6px; border-radius: 2px; text-shadow: 1px 1px 0 rgba(0,0,0,.8);
      max-width: 100%; overflow-wrap: break-word;
    }
    #mlp-sk-mcview-chat.mlp-sk-mcv-chat-active .mlp-sk-mcv-chatline { background: rgba(0,0,0,.62); }
    /* Minecraft-accurate pixel crosshair — two 2×14 white bars with dark shadow */
    #mlp-sk-mcview-crosshair {
      position: absolute; top: 50%; left: 50%; transform: translate(-50%,-50%);
      width: 18px; height: 18px; z-index: 5; pointer-events: none;
    }
    #mlp-sk-mcview-crosshair::before, /* vertical bar */
    #mlp-sk-mcview-crosshair::after  /* horizontal bar */ {
      content: ''; position: absolute; background: rgba(255,255,255,0.92);
    }
    #mlp-sk-mcview-crosshair::before {
      width: 2px; height: 14px; top: 2px; left: 8px;
      box-shadow: -1px 0 0 rgba(0,0,0,0.7), 1px 0 0 rgba(0,0,0,0.7),
                  0 -1px 0 rgba(0,0,0,0.7), 0 15px 0 rgba(0,0,0,0.7);
    }
    #mlp-sk-mcview-crosshair::after {
      width: 14px; height: 2px; top: 8px; left: 2px;
      box-shadow: 0 -1px 0 rgba(0,0,0,0.7), 0 1px 0 rgba(0,0,0,0.7),
                  -1px 0 0 rgba(0,0,0,0.7), 15px 0 0 rgba(0,0,0,0.7);
    }
    /* ── Hotbar — pinned to the true bottom edge like real Minecraft, not floating mid-screen ──
       Styled to match the authentic in-game hotbar: a dark translucent steel-blue tray with
       thin bevelled borders on each slot, and a bright cream/white 2px frame on the active slot. */
    /* ── Death screen overlay ── */
    #mlp-sk-mcview-deathscreen {
      display: none; position: absolute; inset: 0; z-index: 25;
      flex-direction: column; align-items: center; justify-content: center; gap: 16px;
      background: rgba(100,0,0,.0); font-family: 'Minecraft', var(--mlp-font);
    }
    #mlp-sk-mcview-deathscreen.mlp-sk-dead {
      display: flex; animation: mlp-death-fade .9s ease-in forwards;
    }
    @keyframes mlp-death-fade {
      from { background: rgba(100,0,0,0); }
      to   { background: rgba(100,0,0,.72); }
    }
    #mlp-sk-mcview-death-title {
      font-size: 1.6rem; font-weight: 700; color: #ff3030;
      text-shadow: 3px 3px 0 #000, 0 0 18px rgba(255,0,0,.5);
      letter-spacing: .04em;
    }
    #mlp-sk-mcview-death-score {
      font-size: .72rem; color: #ddd; text-shadow: 1px 1px 0 #000;
    }
    #mlp-sk-mcview-respawn-btn {
      padding: 8px 28px; background: #555; color: #fff; cursor: pointer;
      border: 2px solid #888; border-radius: 2px; font-family: 'Minecraft', var(--mlp-font);
      font-size: .75rem; box-shadow: inset 0 -3px 0 rgba(0,0,0,.5);
      transition: filter .1s;
    }
    #mlp-sk-mcview-respawn-btn:hover { filter: brightness(1.28); }
    /* ── Minecraft-accurate hotbar — matches widgets.png pixel borders ─────────
       Outer strip: raised bevel (#fff top-left, #373737 bottom-right)
       Each slot: inset bevel inverted from outer strip
       Active slot: pure white 2px outline outside the slot */
    #mlp-sk-mcview-hotbar {
      position: absolute; bottom: 0; left: 50%; transform: translateX(-50%);
      display: flex; gap: 0; padding: 3px; z-index: 4;
      background: #8b8b8b;
      box-shadow: inset -2px -2px 0 #373737, inset 2px 2px 0 #ffffff,
                  0 0 0 2px #373737;
      image-rendering: pixelated;
    }
    .mlp-sk-mcv-slot {
      width: 36px; height: 36px; margin: 0 1px; background: #8b8b8b;
      box-shadow: inset 2px 2px 0 #373737, inset -2px -2px 0 #ffffff;
      position: relative; display: flex; align-items: center; justify-content: center;
      cursor: pointer; image-rendering: pixelated;
    }
    .mlp-sk-mcv-slot:hover { filter: brightness(1.12); }
    .mlp-sk-mcv-slot.active {
      /* White 2px outline wraps the selected slot, exactly like Minecraft */
      outline: 2px solid #ffffff;
      outline-offset: 0;
      box-shadow: inset 2px 2px 0 #373737, inset -2px -2px 0 #ffffff;
    }
    .mlp-sk-mcv-slot.filled .mlp-sk-gui-slot-icon,
    .mlp-sk-mcv-slot.filled .mlp-sk-gui-slot-badge { width: 26px; height: 26px; }
    .mlp-sk-mcv-slot-key {
      display: none; /* slot numbers hidden — matches real Minecraft look */
    }
    .mlp-sk-mcv-slot-count {
      position: absolute; bottom: 1px; right: 3px; font-family: 'Minecraft', var(--mlp-font);
      font-size: .68rem; font-weight: 700;
      color: #fff; text-shadow: 1.5px 1.5px 0 #000; line-height: 1; pointer-events: none;
    }
    .mlp-sk-mcv-slot .mlp-sk-inv-slot-tooltip { font-family: var(--mlp-font); }

    /* ── Chat / command input bar — press T or click to type, / for commands ── */
    #mlp-sk-mcview-chatbar {
      display: flex; align-items: center; gap: 0;
      background: rgba(0,0,0,.55); border: 1px solid rgba(255,255,255,.2); border-radius: 2px;
      opacity: .82; transition: opacity .12s, border-color .12s;
    }
    #mlp-sk-mcview-chatbar:hover, #mlp-sk-mcview-chatbar.mlp-sk-mcv-chatbar-focus {
      opacity: 1; border-color: rgba(255,255,255,.5);
    }
    #mlp-sk-mcview-chat-prompt {
      padding: 5px 4px 5px 7px; color: #facc15; font-family: 'Minecraft', var(--mlp-font); font-size: .68rem;
    }
    #mlp-sk-mcview-chatinput {
      flex: 1; background: transparent; border: none; outline: none; color: #fff;
      font-family: 'Minecraft', var(--mlp-font); font-size: .68rem; padding: 5px 6px 5px 7px;
    }
    #mlp-sk-mcview-chatinput::placeholder { color: rgba(255,255,255,.45); }

    /* ── Centred survival inventory screen (opened with the Inventory button or the E key) ──
       Unlike the hotbar (always pinned to the bottom edge), the full inventory legitimately
       opens centred on screen in real Minecraft too — this mirrors that. */
    #mlp-sk-mcview-invscreen {
      display: none; position: absolute; inset: 0; z-index: 7;
      background: rgba(0,0,0,.55); align-items: center; justify-content: center;
    }
    #mlp-sk-mcview-invscreen.mlp-sk-mcv-inv-open { display: flex; }
    #mlp-sk-mcview-invbox {
      width: min(860px, 98%); background: #c6c6c6; border-radius: 2px; padding: 14px;
      box-shadow: inset 3px 3px 0 rgba(255,255,255,.6), inset -3px -3px 0 rgba(0,0,0,.45), 0 8px 30px rgba(0,0,0,.6);
      font-family: 'Minecraft', var(--mlp-font);
    }
    #mlp-sk-mcview-invtitle {
      font-size: .72rem; font-weight: 700; color: #3a3a3a; margin-bottom: 8px; text-align: left;
    }
    #mlp-sk-mcview-invtop { display: flex; gap: 14px; margin-bottom: 10px; }
    #mlp-sk-mcview-invarmor { display: flex; flex-direction: column; gap: 3px; }
    #mlp-sk-mcview-invplayer {
      width: 80px; height: 128px; margin: 0 6px; position: relative;
      background-image: url('data:image/png;base64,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');
      background-size: contain; background-repeat: no-repeat; background-position: bottom center;
      image-rendering: pixelated;
    }
    #mlp-sk-mcview-invcraft { margin-left: auto; }
    .mlp-sk-mcv-inv-slot {
      width: 40px; height: 40px; background: #8b8b8b; margin: 1px;
      /* Exact Minecraft inventory slot: dark top-left, white bottom-right (reversed from hotbar) */
      box-shadow: inset 2px 2px 0 #373737, inset -2px -2px 0 #ffffff;
      position: relative; display: flex; align-items: center; justify-content: center;
      cursor: default; image-rendering: pixelated;
    }
    .mlp-sk-mcv-inv-slot.filled { cursor: pointer; }
    .mlp-sk-mcv-inv-slot.filled:hover { filter: brightness(1.15); }
    .mlp-sk-mcv-inv-slot.hotbar-active { outline: 2px solid #ffffff; outline-offset: 0; }
    .mlp-sk-mcv-inv-slot .mlp-sk-gui-slot-icon,
    .mlp-sk-mcv-inv-slot .mlp-sk-gui-slot-badge { width: 24px; height: 24px; }
    .mlp-sk-mcv-inv-slot-count {
      position: absolute; bottom: 0; right: 2px; font-size: .6rem; font-weight: 700;
      color: #fff; text-shadow: 1.5px 1.5px 0 #000; line-height: 1; pointer-events: none;
    }
    #mlp-sk-mcview-invgrid { display: grid; grid-template-columns: repeat(9, 40px); }
    #mlp-sk-mcview-invhotbar { display: grid; grid-template-columns: repeat(9, 40px); margin-top: 6px; }

    /* ── Username join modal ─────────────────────────────────── */
#mlp-sk-username-modal {
    display: none; position: fixed; inset: 0; z-index: 2147483648;
    background: rgba(0,0,0,.65); align-items: center; justify-content: center;
}
#mlp-sk-username-modal.mlp-sk-modal-open { display: flex; }
#mlp-sk-username-box {
    background: #1a1a1a; border: 1px solid rgba(34,197,94,.4);
    border-radius: 10px; padding: 22px 26px; min-width: 300px; max-width: 380px;
    box-shadow: 0 8px 40px rgba(0,0,0,.7), 0 0 0 1px rgba(34,197,94,.15);
    font-family: var(--mlp-font);
}
#mlp-sk-username-box h3 {
    margin: 0 0 6px; font-size: .88rem; font-weight: 700; color: #f0f0f0;
    display: flex; align-items: center; gap: 8px;
}
#mlp-sk-username-box p {
    margin: 0 0 14px; font-size: .69rem; color: #888; line-height: 1.5;
}
#mlp-sk-username-field {
    width: 100%; padding: 8px 10px; background: #0a0a0a;
    border: 1px solid #333; border-radius: 5px; color: #f0f0f0;
    font-family: inherit; font-size: .82rem; outline: none;
    box-sizing: border-box; margin-bottom: 14px; transition: border-color .15s;
}
#mlp-sk-username-field:focus { border-color: #22c55e; }
.mlp-sk-modal-row { display: flex; gap: 8px; justify-content: flex-end; }
.mlp-sk-modal-row button {
    padding: 7px 16px; border-radius: 5px; font-family: inherit;
    font-size: .77rem; font-weight: 700; cursor: pointer; border: none;
    transition: opacity .15s;
}
#mlp-sk-username-cancel { background: rgba(255,255,255,.1); color: #aaa; }
#mlp-sk-username-cancel:hover { opacity: .8; }
#mlp-sk-username-ok { background: #16a34a; color: #fff; }
#mlp-sk-username-ok:hover { opacity: .88; }

/* ── Settings button (topbar) ─────────────────────────────── */
#mlp-sk-settings-btn {
    background: rgba(0,0,0,.2); border-color: rgba(255,255,255,.2);
    color: rgba(255,255,255,.9); padding: 5px 9px; margin-right: 6px;
}
#mlp-sk-settings-btn:hover { background: rgba(0,0,0,.3); color: #fff; }

/* ── Settings Modal ───────────────────────────────────────── */
#mlp-sk-settings-modal {
    display: none; position: fixed; inset: 0; z-index: 2147483647;
    background: rgba(0,0,0,.6); align-items: center; justify-content: center;
}
#mlp-sk-settings-modal.mlp-sk-panel-open { display: flex; }
#mlp-sk-settings-box {
    background: var(--mlp-surface); border: 1px solid var(--mlp-border);
    border-radius: 10px; padding: 20px 24px 18px; width: 100%; max-width: 460px;
    max-height: 84vh; overflow-y: auto;
    box-shadow: 0 8px 40px rgba(0,0,0,.75);
    font-family: var(--mlp-font); display: flex; flex-direction: column; gap: 14px;
}
#mlp-sk-settings-box h3 { margin:0; font-size:.86rem; font-weight:700; color:var(--mlp-text); display:flex; align-items:center; gap:7px; }
.mlp-sk-set-group { display:flex; flex-direction:column; gap:8px; }
.mlp-sk-set-label { font-size:.66rem; font-weight:700; color:var(--mlp-text-muted); text-transform:uppercase; letter-spacing:.04em; }
.mlp-sk-set-row { display:flex; align-items:center; gap:10px; }
.mlp-sk-set-row label { flex:1; font-size:.76rem; color:var(--mlp-text); }
.mlp-sk-set-row select, .mlp-sk-set-row input[type=number] {
    background:#0a0a0a; border:1px solid var(--mlp-border); border-radius:5px;
    color:var(--mlp-text); font-family:inherit; font-size:.76rem; padding:5px 8px; outline:none;
}
.mlp-sk-set-row input[type=color] {
    width:34px; height:26px; padding:0; border:1px solid var(--mlp-border); border-radius:5px; background:none; cursor:pointer;
}
.mlp-sk-theme-swatches { display:flex; flex-wrap:wrap; gap:8px; }
.mlp-sk-theme-swatch {
    width:52px; height:38px; border-radius:6px; cursor:pointer; border:2px solid transparent;
    display:flex; overflow:hidden; position:relative; transition:border-color .15s;
}
.mlp-sk-theme-swatch.active { border-color:#22c55e; }
.mlp-sk-theme-swatch span { flex:1; display:block; }
.mlp-sk-theme-swatch small {
    position:absolute; bottom:1px; left:3px; font-size:.5rem; color:#fff; text-shadow:0 1px 2px rgba(0,0,0,.8);
}
.mlp-sk-settings-footer { display:flex; justify-content:space-between; align-items:center; margin-top:-2px; }
.mlp-sk-settings-footer button {
    padding: 6px 14px; border-radius: 5px; font-family: inherit;
    font-size: .74rem; font-weight: 700; cursor: pointer; border: none; transition: opacity .15s;
}
#mlp-sk-settings-reset { background: rgba(239,68,68,.12); color:#f87171; border:1px solid #ef444433 !important; }
#mlp-sk-settings-reset:hover { opacity:.8; }
#mlp-sk-settings-close { background: rgba(255,255,255,.1); color:#ccc; }
#mlp-sk-settings-close:hover { opacity:.8; }

/* ── Marketplace panel: tab strip + panes (reuses #mlp-sk-addon-panel) ── */
#mlp-sk-addon-tabs { display:flex; gap:4px; padding:8px 10px 0; flex-shrink:0; }
.mlp-sk-market-tab {
    flex:1; padding:6px 4px; border-radius:5px 5px 0 0; font-family:inherit; font-size:.62rem;
    font-weight:700; text-align:center; cursor:pointer; border:1px solid var(--mlp-border); border-bottom:none;
    background:rgba(255,255,255,.02); color:var(--mlp-text-muted); transition:background .15s,color .15s;
}
.mlp-sk-market-tab.active { background:rgba(59,130,246,.12); color:#60a5fa; border-color:#3b82f655; }
.mlp-sk-market-pane { display:none; flex-direction:column; gap:4px; overflow-y:auto; flex:1; }
.mlp-sk-market-pane.active { display:flex; }
.mlp-sk-market-desc { padding:6px 12px; font-size:.62rem; color:#666; line-height:1.4; }
.mlp-sk-theme-row, .mlp-sk-syntax-row {
    display:flex; align-items:center; gap:8px; padding:8px 10px; margin:0 8px; border-radius:6px;
    background:rgba(255,255,255,.03); border:1px solid var(--mlp-border);
}
.mlp-sk-theme-row .mlp-sk-theme-swatch { width:38px; height:28px; flex-shrink:0; }
.mlp-sk-theme-row-info { flex:1; min-width:0; }
.mlp-sk-theme-row-name { font-size:.72rem; font-weight:700; color:var(--mlp-text); }
.mlp-sk-theme-row-desc { font-size:.6rem; color:#666; }
#mlp-sk-market-api-desc { padding:6px 10px; }
#mlp-sk-market-api textarea {
    margin: 0 10px; background:#0a0a0a; border:1px solid var(--mlp-border); border-radius:6px;
    color:var(--mlp-text); font-family:var(--mlp-font); font-size:.66rem; padding:8px; resize:vertical; min-height:80px;
}
#mlp-sk-market-api-install { margin: 8px 10px 0; align-self:flex-start; background:#3b82f6; color:#fff; border:none;
    padding:6px 14px; border-radius:5px; font-family:inherit; font-size:.72rem; font-weight:700; cursor:pointer; }
#mlp-sk-market-api-install:hover { opacity:.88; }
#mlp-sk-market-api-list { margin: 4px 10px 0; display:flex; flex-direction:column; gap:4px; }

/* ── GUI Builder modal ────────────────────────────────────── */
#mlp-sk-guibuilder-modal {
    display:none; position:fixed; inset:0; z-index:2147483647;
    background:rgba(0,0,0,.65); align-items:center; justify-content:center;
}
#mlp-sk-guibuilder-modal.mlp-sk-panel-open { display:flex; }
#mlp-sk-guibuilder-box {
    background: var(--mlp-surface); border:1px solid var(--mlp-border); border-radius:10px;
    padding:18px 20px; width:100%; max-width:540px; max-height:88vh; overflow-y:auto;
    box-shadow:0 8px 40px rgba(0,0,0,.75); font-family:var(--mlp-font);
    display:flex; flex-direction:column; gap:12px;
}
#mlp-sk-guibuilder-box h3 { margin:0; font-size:.86rem; font-weight:700; color:var(--mlp-text); display:flex; align-items:center; gap:7px; }
.mlp-sk-gb-row { display:flex; gap:10px; align-items:center; flex-wrap:wrap; }
.mlp-sk-gb-row label { font-size:.7rem; color:var(--mlp-text-muted); }
.mlp-sk-gb-row input[type=text], .mlp-sk-gb-row select {
    background:#0a0a0a; border:1px solid var(--mlp-border); border-radius:5px; color:var(--mlp-text);
    font-family:inherit; font-size:.74rem; padding:5px 8px; outline:none;
}
#mlp-sk-gb-grid { display:grid; gap:3px; justify-content:start; }
.mlp-sk-gb-slot {
    width:32px; height:32px; border-radius:3px; background:rgba(255,255,255,.04);
    border:1px solid var(--mlp-border); cursor:pointer; position:relative;
    display:flex; align-items:center; justify-content:center; transition:border-color .12s;
}
.mlp-sk-gb-slot:hover { border-color:#3b82f6; }
.mlp-sk-gb-slot.filled { background:rgba(34,197,94,.08); border-color:#22c55e55; }
.mlp-sk-gb-slot img { width:22px; height:22px; image-rendering:pixelated; pointer-events:none; }
#mlp-sk-gb-editrow { display:none; flex-direction:column; gap:8px; padding:10px; background:rgba(255,255,255,.03); border:1px solid var(--mlp-border); border-radius:6px; }
#mlp-sk-gb-editrow.open { display:flex; }
#mlp-sk-gb-editrow input[type=text], #mlp-sk-gb-editrow select { width:100%; box-sizing:border-box; }
.mlp-sk-gb-footer { display:flex; justify-content:space-between; gap:8px; }
.mlp-sk-gb-footer button {
    padding:6px 14px; border-radius:5px; font-family:inherit; font-size:.74rem; font-weight:700;
    cursor:pointer; border:none; transition:opacity .15s;
}
#mlp-sk-gb-insert { background:#16a34a; color:#fff; }
#mlp-sk-gb-insert:hover { opacity:.88; }
#mlp-sk-gb-close { background: rgba(255,255,255,.1); color:#ccc; }
#mlp-sk-gb-close:hover { opacity:.8; }
#mlp-sk-gb-clear-slot { background: rgba(239,68,68,.12); color:#f87171; border:1px solid #ef444433 !important; }
</style>
        <?php
    }

    public static function output_editor() {
        global $post;
        if ( ! is_a( $post, 'WP_Post' ) || ! has_shortcode( $post->post_content, 'sk_editor' ) ) return;
        $ts_sitekey = json_encode( defined( 'CSK_TURNSTILE_SITE_KEY' ) ? CSK_TURNSTILE_SITE_KEY : '' );
        $ajax_url   = json_encode( admin_url( 'admin-ajax.php' ) );
        $nonce      = json_encode( wp_create_nonce( 'csk_chat_nonce' ) );
        ?>
<!-- C-SK Editor Overlay -->
<!-- creeper-sk-editor v1.0.0 -->
<div id="mlp-skript-overlay" role="dialog" aria-modal="true" aria-label="C-SK Editor">

  <!-- Splash screen -->
  <div id="mlp-sk-splash" style="opacity:0;pointer-events:none;">
    <div id="mlp-sk-splash-ring"></div>
    <svg id="mlp-sk-splash-logo" xmlns="http://www.w3.org/2000/svg" width="80" height="80" viewBox="0 0 80 80" shape-rendering="crispEdges" aria-hidden="true">
      <!-- Creeper face pixel art -->
      <rect x="0"  y="0"  width="80" height="80" fill="#4a7c40"/>
      <rect x="0"  y="0"  width="80" height="5"  fill="#2d5c2a"/>
      <rect x="0"  y="75" width="80" height="5"  fill="#2d5c2a"/>
      <rect x="0"  y="0"  width="5"  height="80" fill="#2d5c2a"/>
      <rect x="75" y="0"  width="5"  height="80" fill="#2d5c2a"/>
      <!-- Left eye -->
      <rect x="15" y="18" width="18" height="18" fill="#1a2a18"/>
      <!-- Right eye -->
      <rect x="47" y="18" width="18" height="18" fill="#1a2a18"/>
      <!-- Mouth -->
      <rect x="29" y="42" width="8"  height="8"  fill="#1a2a18"/>
      <rect x="43" y="42" width="8"  height="8"  fill="#1a2a18"/>
      <rect x="15" y="50" width="12" height="8"  fill="#1a2a18"/>
      <rect x="53" y="50" width="12" height="8"  fill="#1a2a18"/>
      <rect x="29" y="58" width="22" height="8"  fill="#1a2a18"/>
      <rect x="37" y="50" width="6"  height="8"  fill="#1a2a18"/>
    </svg>
    <div id="mlp-sk-splash-title"><span>C-SK</span> Editor</div>
    <div id="mlp-sk-splash-sub">C-SK Editor — Minecraft Skript IDE</div>
    <div id="mlp-sk-splash-dots">
      <span class="mlp-sk-splash-dot"></span>
      <span class="mlp-sk-splash-dot"></span>
      <span class="mlp-sk-splash-dot"></span>
    </div>
  </div>

  <!-- Topbar -->
  <div id="mlp-sk-topbar">
    <button id="mlp-sk-sidebar-toggle" type="button" aria-label="Toggle file sidebar">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    </button>
    <div id="mlp-sk-brand">
      <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 80 80" shape-rendering="crispEdges" aria-hidden="true">
        <rect x="0"  y="0"  width="80" height="80" fill="#4a7c40"/>
        <rect x="0"  y="0"  width="80" height="4"  fill="#2d5c2a"/>
        <rect x="0"  y="76" width="80" height="4"  fill="#2d5c2a"/>
        <rect x="0"  y="0"  width="4"  height="80" fill="#2d5c2a"/>
        <rect x="76" y="0"  width="4"  height="80" fill="#2d5c2a"/>
        <rect x="14" y="18" width="16" height="16" fill="#eee"/>
        <rect x="50" y="18" width="16" height="16" fill="#eee"/>
        <rect x="28" y="42" width="8"  height="6"  fill="#1a2a18"/>
        <rect x="44" y="42" width="8"  height="6"  fill="#1a2a18"/>
        <rect x="14" y="48" width="10" height="8"  fill="#1a2a18"/>
        <rect x="56" y="48" width="10" height="8"  fill="#1a2a18"/>
        <rect x="28" y="56" width="24" height="8"  fill="#1a2a18"/>
        <rect x="36" y="48" width="8"  height="8"  fill="#1a2a18"/>
      </svg>
      C-SK Editor
    </div>
    <button id="mlp-sk-back" type="button" aria-label="Back to projects">
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
      Projects
    </button>
    <div id="mlp-sk-title">
      <span id="mlp-sk-name">Untitled</span>
      <span id="mlp-sk-version-badge">Creeper SK 1.0</span>
    </div>
    <button id="mlp-sk-save" class="mlp-sk-btn" type="button">
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
      Save
    </button>
    <button id="mlp-sk-export" class="mlp-sk-btn" type="button">
      <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
      Export
    </button>
  </div>

  <!-- Main split: sidebar + content area -->
  <div id="mlp-sk-main">
    <div id="mlp-sk-sidebar-mob-overlay"></div>
    <!-- Left sidebar -->
    <div id="mlp-sk-sidebar">
      <button id="mlp-sk-sidebar-close" type="button">
        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        Close
      </button>
      <div id="mlp-sk-sidebar-header">
        <div id="csk-sidebar-brand">
          <!-- Realistic Creeper face SVG with gradients and shading -->
          <svg xmlns="http://www.w3.org/2000/svg" width="38" height="38" viewBox="0 0 64 64" shape-rendering="crispEdges" aria-hidden="true">
            <defs>
              <radialGradient id="csk-face" cx="42%" cy="36%" r="68%">
                <stop offset="0%"   stop-color="#82c063"/>
                <stop offset="45%"  stop-color="#559340"/>
                <stop offset="100%" stop-color="#2e5c22"/>
              </radialGradient>
              <linearGradient id="csk-light" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%"   stop-color="rgba(255,255,255,.18)"/>
                <stop offset="100%" stop-color="rgba(0,0,0,.25)"/>
              </linearGradient>
              <filter id="csk-dp">
                <feDropShadow dx="0" dy="2" stdDeviation="2.5" flood-color="#000" flood-opacity=".65"/>
              </filter>
            </defs>
            <!-- Base face with gradient -->
            <rect x="0" y="0" width="64" height="64" fill="url(#csk-face)" filter="url(#csk-dp)"/>
            <!-- Lighting overlay for 3-D feel -->
            <rect x="0" y="0" width="64" height="64" fill="url(#csk-light)"/>
            <!-- Subtle pixel-texture variation (natural Creeper skin) -->
            <rect x="0"  y="0"  width="8" height="8" fill="#2a5620" opacity=".45"/>
            <rect x="16" y="0"  width="8" height="8" fill="#6ab84e" opacity=".3"/>
            <rect x="48" y="0"  width="8" height="8" fill="#2a5620" opacity=".5"/>
            <rect x="56" y="8"  width="8" height="8" fill="#3a6c2c" opacity=".4"/>
            <rect x="0"  y="16" width="8" height="8" fill="#3d7030" opacity=".35"/>
            <rect x="56" y="32" width="8" height="8" fill="#254e1c" opacity=".4"/>
            <rect x="8"  y="56" width="8" height="8" fill="#2a5620" opacity=".5"/>
            <rect x="40" y="56" width="8" height="8" fill="#6ab84e" opacity=".25"/>
            <!-- ── LEFT EYE ── -->
            <!-- Outer dark -->
            <rect x="8"  y="16" width="16" height="16" fill="#111a0e"/>
            <!-- Inner cavity shading -->
            <rect x="9"  y="17" width="6"  height="5"  fill="#1e2b18" opacity=".6"/>
            <!-- Subtle green rim highlight -->
            <rect x="8"  y="16" width="16" height="2"  fill="#3a5e2e" opacity=".4"/>
            <rect x="8"  y="16" width="2"  height="16" fill="#3a5e2e" opacity=".3"/>
            <!-- ── RIGHT EYE ── -->
            <rect x="40" y="16" width="16" height="16" fill="#111a0e"/>
            <rect x="41" y="17" width="6"  height="5"  fill="#1e2b18" opacity=".6"/>
            <rect x="40" y="16" width="16" height="2"  fill="#3a5e2e" opacity=".4"/>
            <rect x="54" y="16" width="2"  height="16" fill="#1a1a16" opacity=".4"/>
            <!-- ── MOUTH (classic Creeper pattern) ── -->
            <!-- Upper-center block -->
            <rect x="24" y="38" width="16" height="8"  fill="#111a0e"/>
            <!-- Left wing -->
            <rect x="8"  y="46" width="14" height="8"  fill="#111a0e"/>
            <!-- Center gap (skin shows through) -->
            <rect x="22" y="46" width="20" height="8"  fill="url(#csk-face)"/>
            <!-- Right wing -->
            <rect x="42" y="46" width="14" height="8"  fill="#111a0e"/>
            <!-- Lower-center block -->
            <rect x="24" y="54" width="16" height="8"  fill="#111a0e"/>
            <!-- Bottom edge shadow -->
            <rect x="0"  y="56" width="64" height="8"  fill="rgba(0,0,0,.18)"/>
            <!-- Top-left gloss -->
            <rect x="0"  y="0"  width="32" height="4"  fill="rgba(255,255,255,.12)"/>
          </svg>
          <div id="csk-sidebar-brand-text">
            <div id="csk-sidebar-brand-name">C-SK Editor</div>
            <div id="csk-sidebar-brand-sub">Minecraft Skript IDE</div>
          </div>
        </div>
      </div>
      <div id="mlp-sk-sidebar-nav">
        <button id="mlp-sk-newfile-btn" class="mlp-sk-sidebar-action" type="button">
          <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
          New File
        </button>
        <button id="mlp-sk-upload-btn" class="mlp-sk-sidebar-action" type="button">
          <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 16 12 12 8 16"/><line x1="12" y1="12" x2="12" y2="21"/><path d="M20.39 18.39A5 5 0 0 0 18 9h-1.26A8 8 0 1 0 3 16.3"/></svg>
          Upload
        </button>
        <button id="mlp-sk-newdir-btn" class="mlp-sk-sidebar-action" type="button">
          <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/><line x1="12" y1="11" x2="12" y2="17"/><line x1="9" y1="14" x2="15" y2="14"/></svg>
          New Directory
        </button>
        <button id="mlp-sk-sidebar-back-btn" class="mlp-sk-sidebar-action" type="button">
          <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
          Back
        </button>
        <input type="file" id="mlp-sk-upload-input" style="display:none" accept=".sk,.txt,.yml,.yaml" multiple>
        <div class="mlp-sk-sidebar-divider"></div>
        <div id="mlp-sk-file-list"></div>
      </div>
      <div id="mlp-sk-sidebar-footer">
        <span id="mlp-sk-sidebar-status">● Ready</span>
      </div>
    </div>

    <!-- Content area -->
    <div id="mlp-sk-content-area">
      <!-- Tab bar -->
      <div id="mlp-sk-tabbar">
        <button class="mlp-sk-tab mlp-sk-tab-active" type="button">
          <span class="mlp-sk-dot" style="background:#22c55e;"></span>
          Skript
        </button>
        <button id="mlp-sk-addon-btn" class="mlp-sk-tabbar-btn" type="button" title="Marketplace — themes, syntax packs, snippet packs & server addons">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
          <span data-i18n="addons">Marketplace</span>
        </button>
        <button id="mlp-sk-guibuilder-btn" class="mlp-sk-tabbar-btn" type="button" title="Visual GUI Builder — design a chest GUI and insert the generated Skript code">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
          <span data-i18n="guibuilder">GUI Builder</span>
        </button>
        <button id="mlp-sk-snippets-btn" class="mlp-sk-tabbar-btn" type="button" title="Insert snippet">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>
          <span data-i18n="snippets">Snippets</span>
        </button>
        <button id="mlp-sk-copy-btn" class="mlp-sk-tabbar-btn" type="button" title="Copy code to clipboard">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>
          Copy
        </button>
      </div>

      <!-- Snippets dropdown -->
      <div id="mlp-sk-snippets-panel"><div id="mlp-sk-snippets-list"></div></div>

      <!-- Monaco editor -->
      <div id="mlp-sk-editor-wrap">
        <div id="mlp-sk-editor"></div>
      </div>

      <!-- Resizer -->
    </div>
  </div>

  <!-- Status bar -->
  <div id="mlp-sk-statusbar">
    <span id="mlp-sk-status-lang">
      <svg width="9" height="9" viewBox="0 0 24 24" fill="currentColor"><circle cx="12" cy="12" r="10"/></svg>
      C-SK Editor
    </span>
    <span id="mlp-sk-status-msg"></span>
    <button id="mlp-sk-refresh-dict-btn" type="button" title="Re-download the latest Minecraft item/enchant/effect and Skript keyword dictionaries used for typo checking">↻ Dictionary</button>
    <span id="mlp-sk-status-pos">Ln 1, Col 1</span>
    <span id="mlp-sk-status-save"></span>
  </div>
</div>

    <!-- Permissions panel -->
<div id="mlp-sk-perms-panel">
  <div id="mlp-sk-perms-box">
    <h3>
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#c084fc" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
      Player Permissions
      <small>affects <code style="color:#a855f7">player has permission</code> checks</small>
    </h3>
    <div id="mlp-sk-perms-player-label">
      <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      <span id="mlp-sk-perms-player-name">Player</span>
    </div>
    <div id="mlp-sk-perms-list">
      <div id="mlp-sk-perms-empty">No permissions granted yet.</div>
    </div>
    <div class="mlp-sk-perms-add-row">
      <input type="text" id="mlp-sk-perms-add-input" placeholder="e.g. myserver.admin" autocomplete="off" spellcheck="false">
      <button id="mlp-sk-perms-add-btn" type="button">+ Add</button>
    </div>
    <div class="mlp-sk-perms-footer">
      <button id="mlp-sk-perms-clear-btn" type="button">✕ Remove All</button>
      <button id="mlp-sk-perms-close-btn" type="button">Done</button>
    </div>
  </div>
</div>

<!-- Username / Join modal -->
<div id="mlp-sk-username-modal">
  <div id="mlp-sk-username-box">
    <h3>
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="0" y="0" width="24" height="24" rx="3" fill="#0a2a0a"/><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4" stroke="#22c55e"/><polyline points="10 17 15 12 10 7" stroke="#22c55e"/><line x1="15" y1="12" x2="3" y2="12" stroke="#22c55e"/></svg>
      Host a test visual server
    </h3>
    <p>Enter your Minecraft username to join and simulate <code style="color:#4ade80;font-size:.68rem;">on join</code> / <code style="color:#4ade80;font-size:.68rem;">on load</code> events from your script.</p>
    <input type="text" id="mlp-sk-username-field" placeholder="YourUsername" maxlength="16" autocomplete="off" spellcheck="false">
    <div class="mlp-sk-modal-row">
      <button id="mlp-sk-username-cancel" type="button">Cancel</button>
      <button id="mlp-sk-username-ok" type="button">
        <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" y1="12" x2="3" y2="12"/></svg>
        Join
      </button>
    </div>
  </div>
</div>

<!-- Skript AI Chat Sidebar -->
<div id="mlp-sk-chat-overlay"></div>
<div id="mlp-sk-chat-sidebar">
  <div id="mlp-sk-chat-header">
    <div id="mlp-sk-chat-title">✦ Skript AI Chat</div>
    <button id="mlp-sk-chat-close" type="button" title="Close chat">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>
  </div>
  <div id="mlp-sk-chat-messages">
    <div class="mlp-sk-chat-empty">Ask the Skript AI assistant anything about your code</div>
  </div>
  <div id="mlp-sk-chat-input-area">
    <textarea id="mlp-sk-chat-input" placeholder="Ask about your Skript code..." rows="2"></textarea>
    <button id="mlp-sk-chat-send" type="button">Send</button>
  </div>
</div>

<!-- Marketplace Panel (themes, syntax packs, snippet packs, server addons, addon API) -->
<div id="mlp-sk-addon-panel">
  <div id="mlp-sk-addon-header">
    <div id="mlp-sk-addon-title">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
      Marketplace
    </div>
    <button id="mlp-sk-addon-close" type="button" title="Close marketplace">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>
  </div>
  <div id="mlp-sk-addon-tabs">
    <div class="mlp-sk-market-tab active" data-market-tab="themes">Themes</div>
    <div class="mlp-sk-market-tab" data-market-tab="syntax">Syntax</div>
    <div class="mlp-sk-market-tab" data-market-tab="plugins">Plugins</div>
    <div class="mlp-sk-market-tab" data-market-tab="api">Addon API</div>
  </div>

  <div id="mlp-sk-market-themes" class="mlp-sk-market-pane active">
    <div class="mlp-sk-market-desc">Editor color themes — click Apply to change almost every color in the program. Fine-tune further in Settings.</div>
    <div id="mlp-sk-market-theme-list"></div>
  </div>

  <div id="mlp-sk-market-syntax" class="mlp-sk-market-pane">
    <div class="mlp-sk-market-desc">Syntax highlighting packs — change the code colors in the editor independently of the UI theme.</div>
    <div id="mlp-sk-market-syntax-list"></div>
  </div>

  <div id="mlp-sk-market-plugins" class="mlp-sk-market-pane">
    <div id="mlp-sk-addon-note">Popular Skript addons — download from SpigotMC or Modrinth and place in your server's /plugins folder.</div>
    <div id="mlp-sk-addon-list"></div>
  </div>

  <div id="mlp-sk-market-api" class="mlp-sk-market-pane">
    <div id="mlp-sk-market-api-desc" class="mlp-sk-market-desc">Install a custom addon manifest (JSON) to add a theme, syntax pack, or snippet pack. Addons are data-only — no code from a manifest is ever executed.<br><br>Example: <code style="color:#60a5fa">{"type":"theme","name":"My Theme","bg":"#101418","surface":"#171c22","border":"#2a323b","text":"#eef2f5","muted":"#7b8794"}</code></div>
    <textarea id="mlp-sk-market-api-input" placeholder='Paste an addon manifest JSON here…' spellcheck="false"></textarea>
    <button id="mlp-sk-market-api-install" type="button">Install Addon</button>
    <div id="mlp-sk-market-api-list"></div>
  </div>
</div>

<!-- Settings Modal -->
<div id="mlp-sk-settings-modal">
  <div id="mlp-sk-settings-box">
    <h3>
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#60a5fa" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
      <span data-i18n="settings">Settings</span>
    </h3>

    <div class="mlp-sk-set-group">
      <div class="mlp-sk-set-label">Language</div>
      <div class="mlp-sk-set-row">
        <label for="mlp-sk-set-lang">Program language</label>
        <select id="mlp-sk-set-lang">
          <option value="en">English</option>
          <option value="es">Español</option>
          <option value="de">Deutsch</option>
          <option value="fr">Français</option>
          <option value="pl">Polski</option>
          <option value="ru">Русский</option>
        </select>
      </div>
    </div>

    <div class="mlp-sk-set-group">
      <div class="mlp-sk-set-label">Theme</div>
      <div class="mlp-sk-theme-swatches" id="mlp-sk-set-theme-swatches"></div>
    </div>

    <div class="mlp-sk-set-group">
      <div class="mlp-sk-set-label">Custom colors</div>
      <div class="mlp-sk-set-row"><label for="mlp-sk-set-c-bg">Background</label><input type="color" id="mlp-sk-set-c-bg"></div>
      <div class="mlp-sk-set-row"><label for="mlp-sk-set-c-surface">Surface</label><input type="color" id="mlp-sk-set-c-surface"></div>
      <div class="mlp-sk-set-row"><label for="mlp-sk-set-c-border">Border</label><input type="color" id="mlp-sk-set-c-border"></div>
      <div class="mlp-sk-set-row"><label for="mlp-sk-set-c-text">Text</label><input type="color" id="mlp-sk-set-c-text"></div>
    </div>

    <div class="mlp-sk-set-group">
      <div class="mlp-sk-set-label">Editor font</div>
      <div class="mlp-sk-set-row">
        <label for="mlp-sk-set-font-family">Font family</label>
        <select id="mlp-sk-set-font-family">
          <option value="'JetBrains Mono','Fira Code','Consolas',monospace">JetBrains Mono</option>
          <option value="'Fira Code','Consolas',monospace">Fira Code</option>
          <option value="'Consolas','Courier New',monospace">Consolas</option>
          <option value="'Cascadia Code','Consolas',monospace">Cascadia Code</option>
          <option value="'Courier New',monospace">Courier New</option>
        </select>
      </div>
      <div class="mlp-sk-set-row">
        <label for="mlp-sk-set-font-size">Font size</label>
        <input type="number" id="mlp-sk-set-font-size" min="10" max="24" step="1">
      </div>
    </div>

    <div class="mlp-sk-settings-footer">
      <button id="mlp-sk-settings-reset" type="button">Reset to Default</button>
      <button id="mlp-sk-settings-close" type="button">Done</button>
    </div>
  </div>
</div>

<!-- Visual GUI Builder Modal -->
<div id="mlp-sk-guibuilder-modal">
  <div id="mlp-sk-guibuilder-box">
    <h3>
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
      <span data-i18n="guibuilder">GUI Builder</span>
    </h3>
    <div class="mlp-sk-gb-row">
      <label for="mlp-sk-gb-title">Title</label>
      <input type="text" id="mlp-sk-gb-title" value="&8&lServer Menu" spellcheck="false">
      <label for="mlp-sk-gb-size">Size</label>
      <select id="mlp-sk-gb-size">
        <option value="9">1 row (9)</option>
        <option value="18">2 rows (18)</option>
        <option value="27" selected>3 rows (27)</option>
        <option value="36">4 rows (36)</option>
        <option value="45">5 rows (45)</option>
        <option value="54">6 rows (54)</option>
      </select>
    </div>
    <div id="mlp-sk-gb-grid"></div>
    <div id="mlp-sk-gb-editrow">
      <div class="mlp-sk-gb-row">
        <label for="mlp-sk-gb-item">Item</label>
        <input type="text" id="mlp-sk-gb-item" list="mlp-sk-gb-item-list" placeholder="e.g. emerald" spellcheck="false">
        <datalist id="mlp-sk-gb-item-list"></datalist>
      </div>
      <input type="text" id="mlp-sk-gb-name" placeholder="Display name, e.g. &aClick me!" spellcheck="false">
      <input type="text" id="mlp-sk-gb-lore" placeholder="Lore (optional)" spellcheck="false">
      <div class="mlp-sk-gb-row">
        <button id="mlp-sk-gb-apply-slot" type="button">Set Slot</button>
        <button id="mlp-sk-gb-clear-slot" type="button">Clear Slot</button>
      </div>
    </div>
    <div class="mlp-sk-gb-footer">
      <button id="mlp-sk-gb-close" type="button">Close</button>
      <button id="mlp-sk-gb-insert" type="button">Insert Code</button>
    </div>
  </div>
</div>

<!-- Toast -->
<div id="mlp-sk-toast"></div>

<!-- Floating AI Chat FAB removed — AI accessible via "Use AI 4 Coding" in sidebar -->

<!-- Monaco Editor (primary code editor) -->
<script src="https://cdn.jsdelivr.net/npm/monaco-editor@0.45.0/min/vs/loader.js"></script>
<script>
(function(){
  require.config({ paths: { 'vs': 'https://cdn.jsdelivr.net/npm/monaco-editor@0.45.0/min/vs' } });
  require(['vs/editor/editor.main'], function() {
    /* AMD callback sets the global; waitForMonacoThenMountSk polls for it */
  });
})();
</script>

<!-- Three.js for 3D Minecraft world preview -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>

<script>
(function(){
'use strict';

/* ── Config ──────────────────────────────────────────────── */
var MLP_SK_LS       = 'mlp_projects';
var MLP_SK_TS_KEY   = <?php echo $ts_sitekey; ?>;
var MLP_SK_AJAX_URL = <?php echo $ajax_url; ?>;
var MLP_SK_NONCE    = <?php echo $nonce; ?>;

/* ── State ───────────────────────────────────────────────── */
var skEditor         = null;
var monacoReady      = false;
var _skActiveId      = null;
var _skUnsaved       = false;
var _skFiles         = {};
var _skActiveFile    = 'main.sk';
var _skFileOrder     = [];
var _skChatBusy      = false;
var _skChatAbort     = null;
var _skUndoStack     = [];
var _skThinkingEl    = null;
var _skChatHistories = {};
var _skTsToken       = '';
var _skTsVerified    = false;
var _skTsPending     = '';
var _skTsWidgetId    = null;
var _skTsWidgetEl    = null;
var _skAddonState    = {};
var _skDragFile      = null;
var _skDragOver      = null;
var _skDragPos       = 'below';
var _skToastTimer    = null;
var _skCurrentOutTab = 'output';
var _skSettings      = null;
var _skGbSize        = 27;
var _skGbSlots       = {};
var _skGbActiveSlot  = null;

/* ── Server simulation state ─────────────────────────────── */
var _skServerJoined   = false;
var _skServerUsername = 'Player';
var _skSimVars        = {}; /* variable store for the current session */
var _skPlayerPerms    = []; /* permission nodes the simulated player holds */
var _skPlayerIsOp     = false; /* true = bypass ALL permission checks (like real Minecraft op), independent of the granted perms list */
var _skConsolePanelOpen = false; /* manual admin console toggle (independent of join state) */
    var _skMcViewOpen     = false; /* whether the "View on Minecraft" preview panel is open */
    var _skMcViewChat     = []; /* rolling chat/log lines shown inside the Minecraft view (rendered HTML strings) */
    var _skSessionInv     = []; /* items given to the player this session, in give-order -- powers the Minecraft view hotbar */
    var _skSessionArmor   = {}; /* {helmet/chestplate/leggings/boots: {item,name}} equipped this session -- persists across mc-view re-renders */
    var _skMcViewSelected = 0; /* index (0-8) of the currently selected/active hotbar slot -- drives the held item shown in the player's hand */
    var _skMcViewInvOpen  = false; /* whether the centred survival-inventory overlay is open inside the Minecraft view */
    var _skMcViewArmTimer = null; /* pending timeout that clears the current swing/use arm animation class */
    var _skMcViewMove = { x: 50, size: 145, keys: {}, raf: null }; /* WASD "movement" state -- pans/zooms the flat backdrop to simulate walking */
    var _skMcViewDead      = false; /* true while the death screen overlay is showing */
    var _skMcViewLocations = {}; /* named saved positions: { name: {x, size} } — set via /set <name> in chat */

/* Toggle the admin op-console panel, regardless of whether a player is "joined". */
function _skToggleConsolePanel(){
    _skConsolePanelOpen = !_skConsolePanelOpen;
    _skUpdateServerUI();
    if(_skConsolePanelOpen){
        var opInputEl = $sk('mlp-sk-op-input');
        if(opInputEl) opInputEl.focus();
        skToast('Admin console opened — commands run with full permissions.', 'succ', 2200);
    }
}

/* ── DOM helper ─────────────────────────────────────────── */
function $sk(id){ return document.getElementById(id); }

/* ── Projects helpers ───────────────────────────────────── */
function getProjects(){ try{ return JSON.parse(localStorage.getItem(MLP_SK_LS)) || []; }catch(e){ return []; } }
function saveProjects(arr){ try{ localStorage.setItem(MLP_SK_LS, JSON.stringify(arr)); }catch(e){} }
function getProject(id){ return getProjects().find(function(p){ return p && p.id === id; }) || null; }
function updateProject(id, patch){
    var arr = getProjects();
    for(var i=0;i<arr.length;i++){ if(arr[i] && arr[i].id === id){ Object.assign(arr[i], patch); break; } }
    saveProjects(arr);
}

/* ── Toast ──────────────────────────────────────────────── */
function skToast(msg, type, ms){
    var el = $sk('mlp-sk-toast');
    if(!el) return;
    el.textContent = msg;
    el.className = 'mlp-sk-show ' + (type === 'err' ? 'mlp-sk-err' : type === 'succ' ? 'mlp-sk-succ' : '');
    clearTimeout(_skToastTimer);
    _skToastTimer = setTimeout(function(){ el.className = ''; }, ms || 2500);
}

/* ── Status bar ─────────────────────────────────────────── */
function setSkStatus(msg){ var el=$sk('mlp-sk-status-msg'); if(el) el.textContent = msg || ''; }
function setSkSave(msg){ var el=$sk('mlp-sk-status-save'); if(el) el.textContent = msg || ''; }

/* ── Output helpers ─────────────────────────────────────── */
function clearSkOutput(){ var el=$sk('mlp-sk-output'); if(el) el.innerHTML = ''; }
function appendSkOutput(text, cls){
    var el = $sk('mlp-sk-output');
    if(!el) return;
    var span = document.createElement('span');
    span.className = 'mlp-sk-out-line' + (cls ? ' ' + cls : '');
    span.textContent = text;
    el.appendChild(span);
    el.scrollTop = el.scrollHeight;
}
function _escHtml(s){ return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;'); }
function appendSkOutputHTML(html, cls){
    var el = $sk('mlp-sk-output');
    if(!el) return;
    var span = document.createElement('span');
    span.className = 'mlp-sk-out-line' + (cls ? ' ' + cls : '');
    span.innerHTML = html;
    el.appendChild(span);
    el.scrollTop = el.scrollHeight;
}

/* ── Minecraft color code rendering ─────────────────────── */
var MLP_MC_COLORS = {
    '0':'#000000','1':'#0000AA','2':'#00AA00','3':'#00AAAA','4':'#AA0000','5':'#AA00AA',
    '6':'#FFAA00','7':'#AAAAAA','8':'#555555','9':'#5555FF','a':'#55FF55','b':'#55FFFF',
    'c':'#FF5555','d':'#FF55FF','e':'#FFFF55','f':'#FFFFFF'
};
function _mcFreshState(){ return { color:'#f0f0f0', bold:false, italic:false, underline:false, strike:false, obf:false }; }
/* Converts &-codes (and legacy § codes) into styled HTML spans, mirroring Minecraft chat formatting. */
function _mcRenderColored(raw){
    var text = String(raw == null ? '' : raw).replace(/\u00A7/g, '&');
    var re = /&(#[0-9a-fA-F]{6}|[0-9a-fk-orK-OR])/g;
    var out = '', cur = _mcFreshState(), lastIndex = 0, m;
    function flush(chunk){
        if(!chunk) return;
        var styles = ['color:' + cur.color];
        if(cur.bold) styles.push('font-weight:700');
        if(cur.italic) styles.push('font-style:italic');
        var deco = [];
        if(cur.underline) deco.push('underline');
        if(cur.strike) deco.push('line-through');
        if(deco.length) styles.push('text-decoration:' + deco.join(' '));
        var cls = cur.obf ? ' mlp-sk-mc-obf' : '';
        out += '<span class="mlp-sk-mc-txt' + cls + '" style="' + styles.join(';') + '">' + _escHtml(chunk) + '</span>';
    }
    while((m = re.exec(text)) !== null){
        flush(text.slice(lastIndex, m.index));
        var code = m[1];
        if(code.charAt(0) === '#'){
            cur = _mcFreshState(); cur.color = code;
        } else {
            code = code.toLowerCase();
            if(code === 'r') cur = _mcFreshState();
            else if(MLP_MC_COLORS[code]){ cur = _mcFreshState(); cur.color = MLP_MC_COLORS[code]; }
            else if(code === 'l') cur.bold = true;
            else if(code === 'o') cur.italic = true;
            else if(code === 'n') cur.underline = true;
            else if(code === 'm') cur.strike = true;
            else if(code === 'k') cur.obf = true;
        }
        lastIndex = re.lastIndex;
    }
    flush(text.slice(lastIndex));
    return out || _escHtml(text);
}

/* Reads the `options:` block so {@name} references can be resolved in the preview. */
function _skParseOptions(code){
    var opts = {}, inOptions = false;
    code.split('\n').forEach(function(line){
        if(/^options:\s*$/.test(line)){ inOptions = true; return; }
        if(!inOptions) return;
        if(!/^[ \t]+\S/.test(line)){ inOptions = false; return; }
        var m = line.match(/^[ \t]+([A-Za-z0-9_\- ]+):\s*(.*)$/);
        if(m) opts[m[1].trim()] = m[2];
    });
    return opts;
}
var MLP_SK_SAMPLE_VALUES = {
    'player':'Admin', 'victim':'Admin', 'attacker':'Herobrine', 'sender':'Admin',
    'loop-player':'Admin',
    /* hyphen form: %arg-1%, %arg-2%, %arg-3% */
    'arg-1':'Admin', 'arg-2':'Steve', 'arg-3':'Alex',
    /* space form: %arg 1%, %arg 2%, %arg 3% — Skript accepts both */
    'arg 1':'Admin', 'arg 2':'Steve', 'arg 3':'Alex'
};
/* Sample values for common {variable} base names (before the first ":" segment),
   used to render a plausible preview when a %{var:%player%}% expression appears
   in chat text, GUI item names, or lore. Purely cosmetic — not real script state. */
var MLP_SK_SAMPLE_VARS = {
    'elo':'1000', 'deaths':'4', 'kills':'12', 'ks':'2',
    'minutter':'15', 'minutter:kits':'15',
    'ak':'&2&lJa', 'auto':'true', 'auto:kits':'true',
    'kit':'true', 'kit:special':'true',
    'coins':'2500', 'money':'2500', 'points':'500', 'level':'7', 'rank':'&6VIP'
};
/* Best-effort substitution of {@options} and %expressions% for a readable preview — not a real interpreter. */
function _skResolvePreviewText(raw, opts, argVals){
    var text = raw.replace(/\{@([A-Za-z0-9_\- ]+)\}/g, function(full, name){
        var key = name.trim();
        return opts.hasOwnProperty(key) ? opts[key] : full;
    });
    /* Pre-pass: resolve %{var:%player%}% / %{var::%loop-player%}% patterns.
       The main regex uses [^%] so it can never capture a token that contains
       a nested %...% — this pass handles those before they get mangled. */
    text = text.replace(/%\{([^{}%]+?)::?%([^%{}]+)%\}%/g, function(full, varPath, innerExpr){
        var innerKey = innerExpr.trim().toLowerCase();
        var innerVal = (argVals && argVals.hasOwnProperty(innerKey) ? argVals[innerKey]
                      : MLP_SK_SAMPLE_VALUES.hasOwnProperty(innerKey) ? MLP_SK_SAMPLE_VALUES[innerKey]
                      : innerExpr);
        var base = varPath.split(/::?/)[0].trim().toLowerCase();
        return MLP_SK_SAMPLE_VARS.hasOwnProperty(base) ? MLP_SK_SAMPLE_VARS[base]
             : '{' + varPath + ':' + innerVal + '}';
    });
    text = text.replace(/%([^%]+)%/g, function(full, expr){
        var raw = expr.trim();
        var key = raw.toLowerCase();
        if(argVals && argVals.hasOwnProperty(key)) return argVals[key];
        if(MLP_SK_SAMPLE_VALUES.hasOwnProperty(key)) return MLP_SK_SAMPLE_VALUES[key];

        /* "amount of players" — server population placeholder */
        if(/^amount\s+of\s+players$/i.test(raw)) return '24';

        /* "<target>'s balance" — economy placeholder */
        var mBal = raw.match(/^(?:colored\s+)?(.+?)'s\s+balance$/i);
        if(mBal) return '1,250$';

        /* "[colored] <target>'s prefix/suffix" — chat-rank placeholder */
        var mPfx = raw.match(/^(colored\s+)?(.+?)'s\s+(prefix|suffix)$/i);
        if(mPfx) return mPfx[3].toLowerCase() === 'prefix' ? '&6[VIP] ' : ' &7Member';

        /* "{var}" or "{var:%player%}" / "{var::%player%}" — brace variable read;
           resolve any nested %...% first, then substitute by base-name lookup. */
        if(raw.charAt(0) === '{' && raw.charAt(raw.length - 1) === '}'){
            var inner = raw.slice(1, -1).replace(/%([^%]+)%/g, function(f2, e2){
                var k2 = e2.trim().toLowerCase();
                if(argVals && argVals.hasOwnProperty(k2)) return argVals[k2];
                if(MLP_SK_SAMPLE_VALUES.hasOwnProperty(k2)) return MLP_SK_SAMPLE_VALUES[k2];
                return e2;
            });
            var base = inner.split(/::?/)[0].trim().toLowerCase();
            if(MLP_SK_SAMPLE_VARS.hasOwnProperty(base)) return MLP_SK_SAMPLE_VARS[base];
            return '{' + inner + '}'; // unknown variable — show it resolved-but-visible
        }

        return expr; // fall back to showing the expression name itself
    });
    return text;
}

/* Extracts the indented body of a `trigger:` block that starts at index i in `lines` (indentation-aware). */
/* Converts leading whitespace to a visual column width, treating each tab as 4 columns,
   so mixed tab/space indentation compares consistently instead of by raw character count. */
function _skIndentOf(line){
    var ws = (line.match(/^[ \t]*/) || [''])[0];
    var col = 0;
    for(var i = 0; i < ws.length; i++) col += ws.charAt(i) === '\t' ? 4 : 1;
    return col;
}
function _skExtractBlockAfter(lines, headerIdx, headerIndentCol){
    var body = [];
    for(var i = headerIdx + 1; i < lines.length; i++){
        var l = lines[i];
        if(!l.trim()) { body.push(l); continue; }
        if(_skIndentOf(l) <= headerIndentCol) break;
        body.push(l);
    }
    return body;
}

/* Finds the `trigger:` body for a `command /name ...:` block, case-insensitively matching the command name. */
function _skFindCommandTrigger(code, cmdName){
    var meta = _skFindCommandMeta(code, cmdName);
    return meta ? meta.triggerBlock : null;
}

/* Returns full command metadata {name, permission, description, usage, aliases[], triggerBlock}
   Matches on command name AND any aliases; returns null if not found. */
function _skFindCommandMeta(code, cmdName){
    var needle = (cmdName || '').toLowerCase().replace(/^\//, '');
    var lines  = code.split('\n');
    for(var i = 0; i < lines.length; i++){
        var t = _skStripComment(lines[i]);
        var m = t.match(/^([ \t]*)command\s+\/(\S+)/i);
        if(!m) continue;
        /* Strip argument placeholders: "command /foo [<player>]:" → "foo" */
        var rawName = m[2].split(/[\s:[({]/)[0].toLowerCase();
        var blockIndent = _skIndentOf(lines[i]);
        var block = _skExtractBlockAfter(lines, i, blockIndent);

        var meta = { name: rawName, permission: null, permissionMessage: null, description: null, usage: null, aliases: [], triggerBlock: null };
        var allNames = [rawName];

        for(var j = 0; j < block.length; j++){
            var bt = _skStripComment(block[j]).trim();
            /* permission message: (must be checked before plain permission: to avoid partial match) */
            var mpm = bt.match(/^permission\s+message\s*:\s*(.+)$/i);
            if(mpm){ meta.permissionMessage = mpm[1].trim().replace(/^["']|["']$/g, ''); }
            /* permission: node */
            var mp = bt.match(/^permission\s*:\s*(.+)$/i);
            if(mp && !mpm){ meta.permission = mp[1].trim().replace(/^["']|["']$/g, ''); }
            /* description: */
            var md = bt.match(/^description\s*:\s*(.+)$/i);
            if(md){ meta.description = md[1].trim(); }
            /* usage: */
            var mu = bt.match(/^usage\s*:\s*(.+)$/i);
            if(mu){ meta.usage = mu[1].trim(); }
            /* aliases: /x, /y or just x, y */
            var ma = bt.match(/^aliases?\s*:\s*(.+)$/i);
            if(ma){
                var toks = ma[1].split(/[\s,]+/).map(function(a){ return a.replace(/^\//, '').trim().toLowerCase(); }).filter(Boolean);
                meta.aliases = toks;
                allNames = allNames.concat(toks);
            }
            /* trigger: body */
            if(/^trigger\s*:\s*$/i.test(bt)){
                var trigIndent = _skIndentOf(block[j]);
                meta.triggerBlock = _skExtractBlockAfter(block, j, trigIndent);
            }
        }

        if(allNames.indexOf(needle) !== -1){
            if(!meta.triggerBlock) meta.triggerBlock = block;
            return meta;
        }
    }
    return null;
}

/* Server op-console: runs any script command with ALL permissions bypassed.
   Also handles the built-in /op <player> command (grants all script perm nodes). */
function _skRunOpCommand(){
    var input = $sk('mlp-sk-op-input');
    if(!input) return;
    var raw = input.value.trim();
    if(!raw){ input.focus(); return; }

    var code = skEditor ? skEditor.getValue() : '';
    var opts = _skParseOptions(code);

    /* Normalise: prepend slash if missing and first word matches a command,
       or is one of the built-in admin commands (op / deop). */
    var trimmed = raw;
    if(trimmed.charAt(0) !== '/'){
        var fw = trimmed.split(/\s+/)[0].toLowerCase();
        if(fw === 'op' || fw === 'deop' || _skFindCommandMeta(code, fw)) trimmed = '/' + trimmed;
    }

    /* Echo with blue admin-console prefix */
    appendSkOutputHTML(
        '<span class="mlp-sk-console-echo" style="color:#60a5fa;">' +
        '<span class="mlp-sk-console-echo-prompt" style="color:#93c5fd;">\u25b6 Admin</span> ' +
        _escHtml(trimmed) + '</span>',
        'mlp-sk-console-echo-line'
    );

    if(trimmed.charAt(0) !== '/'){
        appendSkOutput('Server console only runs commands. Use the chat bar above to send chat.', 'mlp-sk-out-warn');
        input.value = ''; input.focus(); return;
    }

    var parts   = trimmed.slice(1).split(/\s+/);
    var cmdName = parts.shift().toLowerCase();

    /* ── Built-in /op <player> ──
       Mirrors real Minecraft op: flips a single bypass flag that skips
       ALL permission checks entirely, rather than granting individual
       permission nodes. */
    if(cmdName === 'op'){
        var target = parts[0] || _skServerUsername;
        _skPlayerIsOp = true;
        _skRenderPermsPanel();
        appendSkOutput('\u2605 Opped ' + target + ' \u2014 all permission checks are now bypassed (every command is usable regardless of its permission node).', 'mlp-sk-out-ok');
        input.value = ''; input.focus(); return;
    }

    /* ── Built-in /deop <player> ── */
    if(cmdName === 'deop'){
        _skPlayerIsOp = false;
        _skRenderPermsPanel();
        appendSkOutput('\u2606 De-opped ' + (parts[0] || _skServerUsername) + ' \u2014 permission checks are enforced again (only explicitly granted nodes work).', 'mlp-sk-out-ok');
        input.value = ''; input.focus(); return;
    }

    try {
        var meta = _skFindCommandMeta(code, cmdName);
        if(!meta){
            appendSkOutput('Unknown command: /' + cmdName + ' \u2014 not found in this script. Type /help in the player console.', 'mlp-sk-out-err');
        } else {
            /* No permission check in op-console — all commands unlocked */
            var argVals = {};
            parts.forEach(function(a, i){
                argVals['arg-' + (i + 1)] = a;
                argVals['arg ' + (i + 1)] = a;
            });
            _skPrintConsoleResult(_skSimulateBlock(meta.triggerBlock, opts, argVals));
            var openedGuis = _skParseGuiFromBlock(meta.triggerBlock, opts, argVals);
            openedGuis.forEach(function(gui){
                appendSkOutputHTML(_skBuildGuiHtml(gui), 'mlp-sk-out-guiline');
            });
        }
    } catch(err){
        appendSkOutput('Op-console error: ' + err.message, 'mlp-sk-out-err');
    }

    input.value = ''; input.focus();
}

/* Returns an array of all command metas in the script (for /help). */
function _skListAllCommands(code){
    var lines = code.split('\n');
    var cmds  = [];
    for(var i = 0; i < lines.length; i++){
        var t = _skStripComment(lines[i]);
        var m = t.match(/^command\s+\/(\S+)/i);
        if(!m) continue;
        var rawName = m[1].split(/[\s:[({]/)[0];
        var meta = _skFindCommandMeta(code, rawName);
        if(meta) cmds.push(meta);
    }
    return cmds;
}

/* Finds the body of an `on chat:`/`on player chat:` event, if present. */
function _skFindChatEventTrigger(code){
    var lines = code.split('\n');
    for(var i = 0; i < lines.length; i++){
        var t = _skStripComment(lines[i]);
        var m = t.match(/^([ \t]*)on\s+(?:player\s+)?chat\s*:/i);
        if(!m) continue;
        return _skExtractBlockAfter(lines, i, _skIndentOf(lines[i]));
    }
    return null;
}

/* Finds ALL top-level `on <eventNameRe>:` event block bodies (there can be more than one),
   used to auto-run "on join" / "on load" style events when the player joins. */
function _skFindAllEventTriggers(code, eventNameRe){
    var lines = code.split('\n');
    var blocks = [];
    for(var i = 0; i < lines.length; i++){
        var t = _skStripComment(lines[i]);
        var m = t.match(new RegExp('^([ \\t]*)on\\s+(?:' + eventNameRe + ')\\s*:\\s*$', 'i'));
        if(!m) continue;
        blocks.push(_skExtractBlockAfter(lines, i, _skIndentOf(lines[i])));
    }
    return blocks;
}

/* Evaluates a single Skript condition string against the current argVals/opts.
   Returns true/false for known conditions, or true (optimistic) for unknown ones. */
function _skEvalCondition(cond, argVals, opts){
    cond = cond.trim();

    /* Helper: get the typed value of arg N (hyphen or space key), undefined if not provided. */
    function argVal(n){
        if(!argVals) return undefined;
        if(argVals.hasOwnProperty('arg-' + n)) return argVals['arg-' + n];
        if(argVals.hasOwnProperty('arg ' + n)) return argVals['arg ' + n];
        return undefined;
    }

    /* "arg N is not set" */
    var mNotSet = cond.match(/^arg[- ](\d+)\s+is\s+not\s+set$/i);
    if(mNotSet){ var v = argVal(mNotSet[1]); return (v === undefined || v === ''); }

    /* "arg N is set" */
    var mSet = cond.match(/^arg[- ](\d+)\s+is\s+set$/i);
    if(mSet){ var v2 = argVal(mSet[1]); return (v2 !== undefined && v2 !== ''); }

    /* "arg N is not \"X\"" */
    var mIsNot = cond.match(/^arg[- ](\d+)\s+is\s+not\s+"([^"]*)"/i);
    if(mIsNot){ return (argVal(mIsNot[1]) || '') !== mIsNot[2]; }

    /* "arg N is \"X\"" */
    var mIs = cond.match(/^arg[- ](\d+)\s+is\s+"([^"]*)"/i);
    if(mIs){ return (argVal(mIs[1]) || '') === mIs[2]; }

    /* "arg N is not X" (bare word / number / symbolic token like "player") */
    var mIsNotBare = cond.match(/^arg[- ](\d+)\s+is\s+not\s+(\S+)\s*$/i);
    if(mIsNotBare){
        var av3 = argVal(mIsNotBare[1]) || '';
        /* Resolve symbolic tokens (player, sender, etc.) to their sample value before comparing */
        var tok3 = MLP_SK_SAMPLE_VALUES.hasOwnProperty(mIsNotBare[2].toLowerCase())
            ? MLP_SK_SAMPLE_VALUES[mIsNotBare[2].toLowerCase()]
            : mIsNotBare[2];
        return !(av3 === tok3 || av3.toLowerCase() === tok3.toLowerCase());
    }

    /* "arg N is X" (bare word / number / symbolic token) */
    var mIsBare = cond.match(/^arg[- ](\d+)\s+is\s+(\S+)\s*$/i);
    if(mIsBare){
        var av = argVal(mIsBare[1]) || '';
        var tok = MLP_SK_SAMPLE_VALUES.hasOwnProperty(mIsBare[2].toLowerCase())
            ? MLP_SK_SAMPLE_VALUES[mIsBare[2].toLowerCase()]
            : mIsBare[2];
        return av === tok || av.toLowerCase() === tok.toLowerCase();
    }

    /* "player has permission \"X\"" — op bypasses everything, otherwise check _skPlayerPerms (normalize case to match _skAddPerm) */
    var mHasPerm = cond.match(/^player\s+has\s+permission\s+"([^"]*)"/i);
    if(mHasPerm){ return _skPlayerIsOp || _skPlayerPerms.indexOf(mHasPerm[1].trim().toLowerCase()) !== -1; }

    /* "player does not have permission \"X\"" */
    var mNoPerm = cond.match(/^player\s+(?:does\s+not|doesn't)\s+have\s+permission\s+"([^"]*)"/i);
    if(mNoPerm){ return !_skPlayerIsOp && _skPlayerPerms.indexOf(mNoPerm[1].trim().toLowerCase()) === -1; }

    /* Unknown condition — run the body optimistically */
    return true;
}

/* Runs the send/broadcast/message effects inside a block of Skript lines, resolving args/placeholders.
   Evaluates if/else conditions by indentation so only the correct branch fires. */
function _skSimulateBlock(blockLines, opts, argVals){
    var out = [];
    /* Scoreboard/sidebar effects can appear a dozen+ times per event (one "set score"
       line per row) — collapse them into a single summary line per target instead of
       flooding the output. */
    var _sbTitle = {}; var _sbCount = {}; var _sbRows = {};
    /* Tracks whether a "cancel event" line was executed anywhere in the block — callers
       (e.g. the block break/place handlers) use this to decide whether the underlying
       in-world action should actually happen, mirroring real Skript's cancel-event effect. */
    var cancelled = false;

    /* Recursive executor: walks lines[] from index `start`, only processing
       lines whose indentation is >= minIndent. Returns when it hits a line
       that is less-indented than minIndent (i.e. back at the caller's level). */
    function exec(lines, start, minIndent){
        var i = start;
        while(i < lines.length){
            var line   = lines[i];
            var t      = _skStripComment(line).trim();
            if(!t){ i++; continue; }

            var indent = _skIndentOf(line);
            if(indent < minIndent) break; /* risen above our scope */

            /* ── if <condition>: ── */
            var mIf = t.match(/^if\s+(.+?)\s*:\s*$/i);
            if(mIf){
                /* Collect the if-body (lines more-indented than this line) */
                var condition = mIf[1];
                var bodyStart = i + 1;
                var j = bodyStart;
                while(j < lines.length){
                    var jt = _skStripComment(lines[j]).trim();
                    if(!jt){ j++; continue; }
                    if(_skIndentOf(lines[j]) <= indent) break;
                    j++;
                }
                /* Evaluate condition; walk the else-if / else chain at this indent */
                var satisfied = _skEvalCondition(condition, argVals, opts);
                if(satisfied) exec(lines, bodyStart, indent + 1);

                i = j; /* advance past if-body */
                /* Walk any chained else-if / else blocks */
                chainLoop: while(i < lines.length){
                    var ct = _skStripComment(lines[i]).trim();
                    if(!ct){ i++; continue; }
                    if(_skIndentOf(lines[i]) !== indent) break chainLoop;

                    /* else if <cond>: */
                    var mElseIf = ct.match(/^else\s+if\s+(.+?)\s*:\s*$/i);
                    if(mElseIf){
                        var eic = mElseIf[1];
                        var eiBodyStart = i + 1;
                        var ei = eiBodyStart;
                        while(ei < lines.length){
                            var eit = _skStripComment(lines[ei]).trim();
                            if(!eit){ ei++; continue; }
                            if(_skIndentOf(lines[ei]) <= indent) break;
                            ei++;
                        }
                        if(!satisfied){
                            var eiRes = _skEvalCondition(eic, argVals, opts);
                            if(eiRes){ exec(lines, eiBodyStart, indent + 1); satisfied = true; }
                        }
                        i = ei;
                        continue chainLoop;
                    }

                    /* else: */
                    if(/^else\s*:\s*$/i.test(ct)){
                        var elBodyStart = i + 1;
                        var el = elBodyStart;
                        while(el < lines.length){
                            var elt = _skStripComment(lines[el]).trim();
                            if(!elt){ el++; continue; }
                            if(_skIndentOf(lines[el]) <= indent) break;
                            el++;
                        }
                        if(!satisfied) exec(lines, elBodyStart, indent + 1);
                        i = el;
                        break chainLoop; /* else is always the end of a chain */
                    }

                    break chainLoop; /* not else/else-if — stop chain */
                }
                continue;
            }

            /* ── orphan else / else-if: (skip its body — was consumed above if paired) ── */
            if(/^else(\s+if\b|\s*:)/i.test(t)){
                i++;
                while(i < lines.length){
                    var bt = _skStripComment(lines[i]).trim();
                    if(!bt){ i++; continue; }
                    if(_skIndentOf(lines[i]) <= indent) break;
                    i++;
                }
                continue;
            }

            /* ── loop N times: ── */
            var mLoopTimes = t.match(/^loop\s+(\d+)\s+times?\s*:\s*$/i);
            if(mLoopTimes){
                var loopCount = Math.min(Math.max(parseInt(mLoopTimes[1], 10) || 0, 0), 300);
                var loopBodyStart = i + 1;
                var li = loopBodyStart;
                while(li < lines.length){
                    var lt = _skStripComment(lines[li]).trim();
                    if(!lt){ li++; continue; }
                    if(_skIndentOf(lines[li]) <= indent) break;
                    li++;
                }
                for(var loopIter = 0; loopIter < loopCount; loopIter++){
                    exec(lines, loopBodyStart, indent + 1);
                }
                i = li;
                continue;
            }

            /* ── send / broadcast / message ── */
            var m = t.match(/^(send|broadcast|message)\s+"([^"]*)"(?:\s+to\s+(.+?))?\s*:?$/i);
            if(m){
                var kind = m[1].toLowerCase();
                var target;
                if(kind === 'broadcast'){
                    target = 'broadcast · all players';
                } else {
                    var rawTarget = m[3] ? m[3].trim().toLowerCase() : 'player';
                    var resolvedTarget = (argVals && argVals.hasOwnProperty(rawTarget))
                        ? argVals[rawTarget]
                        : (MLP_SK_SAMPLE_VALUES.hasOwnProperty(rawTarget)
                            ? MLP_SK_SAMPLE_VALUES[rawTarget]
                            : (m[3] ? m[3].trim() : 'player'));
                    target = 'to ' + resolvedTarget;
                }
                var resolved = _skResolvePreviewText(m[2], opts, argVals);
                out.push({ html: _mcRenderColored(resolved), target: target });
                i++;
                continue;
            }

            /* ── give player <item> ── */
            /* Skript give effect — four common orderings, plus optional trailing
               "with lore \"X\"" and "of <enchant> <level>" clauses that are stripped
               off before matching the core item/name so they don't break the regex:
               A) give player [N] [a] <item> [named "X"] [with lore "Y"]
               B) give [N] [a] <item> to player [named "X"] [with lore "Y"]
               C) give [N] [a] <item> named "X" to player   (name before "to")
               D) give player [N] of [a] <item> [named "X"] (with "of") */
            if(/^give\b/i.test(t)){
                var gLine = t;
                var gLoreRaw = null;
                var mLore = gLine.match(/\s+with\s+lore\s+"([^"]*)"\s*$/i);
                if(mLore){ gLoreRaw = mLore[1]; gLine = gLine.slice(0, mLore.index); }
                var mEnchantTail = gLine.match(/\s+of\s+[a-z]+\s+\d+\s*$/i);
                var gEnchant = null;
                if(mEnchantTail && !/\s+named\s+"/i.test(gLine.slice(mEnchantTail.index))){
                    gEnchant = gLine.slice(mEnchantTail.index).replace(/^\s+of\s+/i, '').trim();
                    gLine = gLine.slice(0, mEnchantTail.index);
                }
                var _giveTarget = /(?:the\s+)?(?:player|attacker|victim|sender)/i;
                var mGiveA = gLine.match(new RegExp(
                    '^give\\s+(' + _giveTarget.source + ')\\s+(?:(\\d+)\\s+)?(?:of\\s+)?(?:a\\s+)?([a-z][a-z0-9 _\\-]*?)(?:\\s+of\\s+[a-z]+\\s+\\d+)?(?:\\s+named\\s+"([^"]*)")?$', 'i'));
                var mGiveB = !mGiveA && gLine.match(new RegExp(
                    '^give\\s+(?:(\\d+)\\s+)?(?:a\\s+)?([a-z][a-z0-9 _\\-]*?)(?:\\s+of\\s+[a-z]+\\s+\\d+)?\\s+to\\s+(' + _giveTarget.source + ')(?:\\s+named\\s+"([^"]*)")?$', 'i'));
                var mGiveC = !mGiveA && !mGiveB && gLine.match(new RegExp(
                    '^give\\s+(?:(\\d+)\\s+)?(?:a\\s+)?([a-z][a-z0-9 _\\-]*?)\\s+named\\s+"([^"]*)"\\s+to\\s+(' + _giveTarget.source + ')$', 'i'));
                var giveM = mGiveA || mGiveB || mGiveC;
                if(giveM){
                    /* capture-group indices differ by form: A(1=target,2=count,3=item,4=name)
                       B(1=count,2=item,3=target,4=name)  C(1=count,2=item,3=name,4=target) */
                    var gCount, gItemRaw, gNameRaw;
                    if(mGiveA){ gCount = mGiveA[2]; gItemRaw = mGiveA[3]; gNameRaw = mGiveA[4]; }
                    else if(mGiveB){ gCount = mGiveB[1]; gItemRaw = mGiveB[2]; gNameRaw = mGiveB[4]; }
                    else           { gCount = mGiveC[1]; gItemRaw = mGiveC[2]; gNameRaw = mGiveC[3]; }
                    gCount = parseInt(gCount || '1', 10) || 1;
                    gItemRaw = (gItemRaw || '').trim().replace(/\s+/g, '_').toLowerCase();
                    var gName = gNameRaw ? _skResolvePreviewText(gNameRaw, opts, argVals) : gItemRaw.replace(/_/g, ' ');
                    var gLoreResolved = gLoreRaw ? _skResolvePreviewText(gLoreRaw, opts, argVals) : null;
                    if(gItemRaw) out.push({ inv: { item: gItemRaw, name: gName, count: gCount, lore: gLoreResolved, enchant: gEnchant } });
                    i++; continue;
                }
            }

            /* ── set/add/remove/delete/clear {variable} (silent — plain variable bookkeeping,
               not a player-visible effect; values are resolved elsewhere via _skSimVars). ── */
            if(/^(?:set|add|remove|delete|clear)\b.*\{[^}]*\}/i.test(t) && !/\b(?:helmet|chestplate|leggings|boots|health)\b/i.test(t)){
                i++; continue;
            }

            /* ── wait <N> [seconds|ticks] — a delay marker, nothing to show ── */
            if(/^wait\s+\d+\s*(seconds?|ticks?|minutes?)?\s*$/i.test(t)){
                i++; continue;
            }

            /* ── stop — flow control only, nothing to show ── */
            if(/^stop\s*$/i.test(t)){ i++; continue; }

            /* ── cancel event — marks the block/place/etc. action as cancelled so the
               caller can undo/prevent the real-world side effect (nothing to print). ── */
            if(/^cancel\s+event\s*$/i.test(t)){ cancelled = true; i++; continue; }

            /* ── loop <collection>: — structural header only; its body still runs
               (simplified as unconditional) so nothing to print for the header itself. ── */
            if(/^loop\s+.+:\s*$/i.test(t)){ i++; continue; }

            /* ── scoreboard/sidebar effects — a real script can set a dozen+ "set score"
               lines per event (one per row); collapse them into a single summary line
               per target instead of flooding the console. ── */
            var mSbTitle = t.match(/^set\s+name\s+of\s+sidebar\s+of\s+(.+?)\s+to\s+"([^"]*)"$/i);
            if(mSbTitle){
                var sbT = mSbTitle[1].trim();
                _sbTitle[sbT] = _skResolvePreviewText(mSbTitle[2], opts, argVals); /* resolve %vars%, keep &-codes */
                if(!_sbCount[sbT]) _sbCount[sbT] = 0;
                i++; continue;
            }
            var mSbScore = t.match(/^set\s+score\s+"([^"]*)"\s+in\s+sidebar\s+of\s+(.+?)\s+to\s+(\d+)$/i);
            if(mSbScore){
                var sbT2 = mSbScore[2].trim();
                _sbCount[sbT2] = (_sbCount[sbT2] || 0) + 1;
                if(!_sbRows[sbT2]) _sbRows[sbT2] = [];
                _sbRows[sbT2].push({ label: _skResolvePreviewText(mSbScore[1], opts, argVals), value: parseInt(mSbScore[3], 10) }); /* resolve %vars%, keep &-codes */
                i++; continue;
            }

            /* ── make <target> execute command "X" ── */
            var mMakeExec = t.match(/^make\s+(.+?)\s+execute\s+command\s+"([^"]+)"$/i);
            if(mMakeExec){ out.push({ fx: 'exec', icon: '\u25b6', label: mMakeExec[1].trim() + ' ran command "' + mMakeExec[2] + '"' }); i++; continue; }

            /* ── drop <item> at <target> ── */
            var mDrop = t.match(/^drop\s+(?:(\d+)\s+)?(?:a\s+)?([a-z][a-z0-9 _\-]*?)\s+at\s+(.+)$/i);
            if(mDrop){
                var dCount = parseInt(mDrop[1] || '1', 10) || 1;
                out.push({ fx: 'drop', icon: '\ud83d\udce6', label: 'Dropped ' + (dCount > 1 ? dCount + 'x ' : '') + mDrop[2].trim() + ' at ' + mDrop[3].trim() });
                i++; continue;
            }

            /* ── set line N [of sign] to "X" — sign-edit effect ── */
            var mSetLine = t.match(/^set\s+line\s+(\d+)\s+to\s+"([^"]*)"$/i);
            if(mSetLine){ out.push({ fx: 'sign', icon: '\ud83e\udeb5', label: 'Set sign line ' + mSetLine[1] + ' to "' + _skStripMcCodes(mSetLine[2]) + '"' }); i++; continue; }

            /* ── set helmet/chestplate/leggings/boots of player to <item> ── */
            var mArmorSet = t.match(/^set\s+(helmet|chestplate|leggings|boots)\s+of\s+(?:(?:the\s+)?(?:player|attacker|victim|sender))\s+to\s+([a-z][a-z0-9 _\-]*)$/i);
            if(mArmorSet){
                var aSlot = mArmorSet[1].toLowerCase();
                var aItem = mArmorSet[2].trim().replace(/\s+/g, '_').toLowerCase();
                out.push({ armor: { slot: aSlot, item: aItem, name: aItem.replace(/_/g, ' ') } });
                i++; continue;
            }

            /* ── equip player with <item> (SkQuery / alternate Skript) ── */
            var mEquip = t.match(/^equip\s+(?:(?:the\s+)?(?:player|attacker|victim|sender))\s+with\s+([a-z][a-z0-9 _\-]*)$/i);
            if(mEquip){
                var eItem = mEquip[1].trim().replace(/\s+/g, '_').toLowerCase();
                var eSlot = /helmet/i.test(eItem) ? 'helmet'
                    : /chestplate/i.test(eItem) ? 'chestplate'
                    : /leggings/i.test(eItem) ? 'leggings'
                    : /boots/i.test(eItem) ? 'boots' : null;
                if(eSlot) out.push({ armor: { slot: eSlot, item: eItem, name: eItem.replace(/_/g, ' ') } });
                else out.push({ inv: { item: eItem, name: eItem.replace(/_/g, ' '), count: 1 } });
                i++; continue;
            }

            /* ── Rich effect recognisers: give these common effects a proper icon +
               description instead of falling through to the generic echo. ── */
            var mHeal = t.match(/^heal\s+(.+)$/i);
            if(mHeal){ out.push({ fx: 'heal', icon: '\u2764', label: 'Healed ' + mHeal[1].trim() }); i++; continue; }

            var mFeed = t.match(/^feed\s+(.+)$/i);
            if(mFeed){ out.push({ fx: 'feed', icon: '\ud83c\udf56', label: 'Fed ' + mFeed[1].trim() }); i++; continue; }

            var mKill = t.match(/^kill\s+(.+)$/i);
            if(mKill){
                out.push({ fx: 'kill', icon: '\u2620', label: 'Killed ' + mKill[1].trim() });
                if(_skMcViewOpen && /player|%player%/i.test(mKill[1])) setTimeout(_skMcViewShowDeath, 120);
                i++; continue;
            }

            var mDamage = t.match(/^damage\s+(.+?)\s+by\s+(.+)$/i);
            if(mDamage){ out.push({ fx: 'damage', icon: '\u2694', label: 'Damaged ' + mDamage[1].trim() + ' by ' + mDamage[2].trim() }); i++; continue; }

            var mTp = t.match(/^teleport\s+(.+?)\s+to\s+(.+)$/i);
            if(mTp){
                out.push({ fx: 'teleport', icon: '\u2728', label: 'Teleported ' + mTp[1].trim() + ' to ' + mTp[2].trim() });
                if(_skMcViewOpen && /player|%player%/i.test(mTp[1])){
                    /* Resolve variable name — substitute %player% with actual username */
                    var _tpRaw = mTp[2].trim().replace(/%(?:loop-)?player%/gi, _skServerUsername || 'Player');
                    var _tpName = _tpRaw.replace(/[{}"']/g,'').trim();
                    if(_skMcViewLocations[_tpName.toLowerCase()]) setTimeout(function(){ _skMcViewTeleportTo(_tpName); }, 80);
                }
                i++; continue;
            }

            /* ── Auto-detect "set {var} to location of player" — saves current visual position ── */
            var mSetLoc = t.match(/^set\s+\{([^}]+)\}\s+to\s+location\s+of\s+(?:loop-)?player/i);
            if(mSetLoc && _skMcViewOpen){
                var _locKey = mSetLoc[1].replace(/%(?:loop-)?player%/gi, _skServerUsername || 'Player').toLowerCase().trim();
                _skMcViewLocations[_locKey] = { x: _skMcViewMove.x, size: _skMcViewMove.size };
                _skMcViewPushChat('<span style="color:#55ffff;">\ud83d\udccd Location saved to {' + _escHtml(mSetLoc[1]) + '}.</span>');
            }

            var mPotion = t.match(/^apply\s+(.+?)\s+(?:of\s+tier\s+(\d+)\s+)?to\s+(.+?)(?:\s+for\s+(\d+)\s*(seconds?|ticks?))?$/i);
            if(mPotion){
                out.push({ fx: 'potion', icon: '\ud83e\uddea', label: 'Applied ' + mPotion[1].trim()
                    + (mPotion[2] ? ' (tier ' + mPotion[2] + ')' : '') + ' to ' + mPotion[3].trim()
                    + (mPotion[4] ? ' for ' + mPotion[4] + ' ' + mPotion[5] : '') });
                i++; continue;
            }

            var mSound = t.match(/^play\s+sound\s+"?([^"]+?)"?(?:\s+(?:to|at)\s+(.+))?$/i);
            if(mSound){ out.push({ fx: 'sound', icon: '\ud83d\udd0a', label: 'Played sound "' + mSound[1].trim() + '"' + (mSound[2] ? ' to ' + mSound[2].trim() : '') }); i++; continue; }

            var mParticle = t.match(/^(?:play|show|spawn)\s+([a-z][a-z0-9 _\-]*?)\s+particle[s]?(?:\s+(?:at|on|to)\s+(.+))?$/i);
            if(mParticle){ out.push({ fx: 'particle', icon: '\u2726', label: 'Spawned ' + mParticle[1].trim() + ' particles' + (mParticle[2] ? ' at ' + mParticle[2].trim() : '') }); i++; continue; }

            var mLightning = t.match(/^strike\s+lightning\s+(?:effect\s+)?(?:at|on)\s+(.+)$/i);
            if(mLightning){ out.push({ fx: 'lightning', icon: '\u26a1', label: 'Struck lightning at ' + mLightning[1].trim() }); i++; continue; }

            var mSetHealth = t.match(/^set\s+health\s+of\s+(.+?)\s+to\s+(.+)$/i);
            if(mSetHealth){
                out.push({ fx: 'health', icon: '\u2764', label: 'Set health of ' + mSetHealth[1].trim() + ' to ' + mSetHealth[2].trim() });
                if(_skMcViewOpen && /player|%player%/i.test(mSetHealth[1])){
                    var _hv = parseFloat(mSetHealth[2]);
                    if(!isNaN(_hv)){ _skLiveStats.health = Math.max(0, Math.min(_skLiveStats.maxHealth, _hv)); }
                    if(!isNaN(_hv) && _hv <= 0) setTimeout(_skMcViewShowDeath, 120); else _skRenderMcView();
                }
                i++; continue;
            }

            var mClearInv = t.match(/^clear\s+(?:the\s+)?inventory\s+of\s+(.+)$/i);
            if(mClearInv){ out.push({ fx: 'clear', icon: '\ud83d\uddd1', label: 'Cleared inventory of ' + mClearInv[1].trim() }); i++; continue; }

            var mCloseInv = t.match(/^close\s+(?:the\s+)?inventory\s+(?:of|for)\s+(.+)$/i);
            if(mCloseInv){ out.push({ fx: 'close', icon: '\ud83d\udeaa', label: 'Closed inventory for ' + mCloseInv[1].trim() }); i++; continue; }

            var mExe = t.match(/^execute\s+(?:console\s+command\s+)?"([^"]+)"$/i);
            if(mExe){ out.push({ fx: 'exec', icon: '\u25b6', label: 'Executed command "' + mExe[1] + '"' }); i++; continue; }

            /* ── Generic effect echo (fallback for anything not recognised above) ── */
            if(!/^(trigger:|permission:|description:|cooldown:|aliases:|usage:)/i.test(t)){
                var em = t.match(/^([a-z][a-z\-]*)\b/i);
                if(em){
                    /* For effects that did not match any specific pattern above,
                       emit a generic echo so the user sees *something* ran. */
                    out.push({ effect: em[1] });
                }
            }
            i++;
        }
    }

    exec(blockLines, 0, 0);

    /* Flush collapsed scoreboard/sidebar summaries, one line per target. */
    Object.keys(_sbCount).forEach(function(target){
        var title = _sbTitle[target];
        var rows = _sbCount[target];
        var label = 'Updated scoreboard for ' + target
            + (title ? ': "' + title + '"' : '')
            + (rows ? ' (' + rows + ' row' + (rows === 1 ? '' : 's') + ')' : '');
        out.push({ fx: 'scoreboard', icon: '\ud83d\udccb', label: label,
                   sbTitle: title || null, sbTarget: target, sbRows: (_sbRows[target] || []) });
    });

    out.cancelled = cancelled;
    return out;
}

/* Renders {html,target}/{effect}/{inv}/{armor} entries from _skSimulateBlock.
   Chat lines print inline; inv/armor items are collected into a single
   player-inventory grid rendered at the end. */
function _skPrintConsoleResult(lines){
    var chatLines = [], invItems = [], armorMap = {};
    lines.forEach(function(l){
        if(l.inv)        invItems.push(l.inv);
        else if(l.armor) armorMap[l.armor.slot] = l.armor;
        else             chatLines.push(l);
    });

    var hasInv = invItems.length > 0 || Object.keys(armorMap).length > 0;
    if(!chatLines.length && !hasInv){
        appendSkOutput('(no output — nothing in this trigger sends a message or gives items)', 'mlp-sk-out-info');
        return;
    }

    chatLines.forEach(function(l){
        if(l.html){
            appendSkOutputHTML(
                '<span class="mlp-sk-chat-preview-line">' +
                    '<span class="mlp-sk-chat-preview-text">' + l.html + '</span>' +
                    '<span class="mlp-sk-chat-preview-target">' + _escHtml(l.target) + '</span>' +
                '</span>',
                'mlp-sk-out-chatline'
            );
        } else if(l.fx){
            /* Rich, recognised effect — icon + human-readable description */
            if(l.fx === 'scoreboard' && l.sbRows && l.sbRows.length > 0){
                /* Visual Minecraft-style sidebar scoreboard widget */
                var sbHtml = '<div class="mlp-sk-sb-wrap">';
                sbHtml += '<div class="mlp-sk-sb-header">' + _mcRenderColored(l.sbTitle || 'Scoreboard') + '</div>';
                sbHtml += '<div class="mlp-sk-sb-rows">';
                /* Sort rows by value descending, like Minecraft sidebar */
                var sorted = l.sbRows.slice().sort(function(a,b){ return b.value - a.value; });
                sorted.forEach(function(row){
                    /* Skip blank spacer rows (pure whitespace, used only for ordering) */
                    var stripped = _skStripMcCodes(row.label).replace(/\s/g, '');
                    if(!stripped){
                        sbHtml += '<div class="mlp-sk-sb-spacer"></div>';
                        return;
                    }
                    sbHtml += '<div class="mlp-sk-sb-row">' +
                        '<span class="mlp-sk-sb-row-label">' + _mcRenderColored(row.label) + '</span>' +
                        '</div>';
                });
                sbHtml += '</div>';
                sbHtml += '<div class="mlp-sk-sb-target">sidebar · ' + _escHtml(l.sbTarget || 'player') + '</div>';
                sbHtml += '</div>';
                appendSkOutputHTML(sbHtml, 'mlp-sk-out-fxline');
            } else {
                appendSkOutputHTML(
                    '<span class="mlp-sk-fx-line mlp-sk-fx-' + _escHtml(l.fx) + '">' +
                        '<span class="mlp-sk-fx-icon">' + l.icon + '</span> ' +
                        '<span class="mlp-sk-fx-label">' + _escHtml(l.label) + '</span>' +
                    '</span>',
                    'mlp-sk-out-fxline'
                );
            }
        } else if(l.effect){
            appendSkOutput('> ran effect: ' + l.effect, 'mlp-sk-out-info');
        }
    });

    if(hasInv){
        appendSkOutputHTML(_skBuildInventoryHtml(invItems, armorMap), 'mlp-sk-out-guiline');
    }
    if(invItems.length || Object.keys(armorMap).length){
        invItems.forEach(function(gi){ _skSessionInv.push(gi); });
        Object.keys(armorMap).forEach(function(slot){ _skSessionArmor[slot] = armorMap[slot]; });
        if(_skMcViewOpen) _skRenderMcView();
    }
}

/* ── Inline chest-GUI preview (rendered under a command's console output) ── */
var _ITEM_COLORS = {
    emerald:'#22c55e', diamond:'#38bdf8', iron:'#94a3b8', gold:'#fbbf24',
    redstone:'#ef4444', coal:'#374151', lapis:'#3b82f6', quartz:'#f5f5f4',
    barrier:'#dc2626', red_wool:'#dc2626', green_wool:'#16a34a',
    yellow_wool:'#d97706', blue_wool:'#1d4ed8', white_wool:'#e5e7eb',
    book:'#d4a76a', enchanted_book:'#7c3aed',
    compass:'#78716c', clock:'#d97706', paper:'#fef3c7',
    nether_star:'#fbbf24', beacon:'#34d399', chest:'#854d0e',
    crafting_table:'#854d0e', furnace:'#78716c',
    dirt:'#713f12', grass_block:'#22c55e', stone:'#6b7280',
    glass:'#bae6fd', oak_log:'#92400e', birch_log:'#d6d3d1',
};
function _skStripMcCodes(s){ return String(s || '').replace(/&[0-9a-fklmnorA-FKLMNOR]/g, ''); }

/* ── Known Minecraft item/material names + common variable words ──────────
   Used by the validator to catch typos like "nam5" (should be "name") or
   "emrald" (should be "emerald") — not an exhaustive vanilla item list,
   just enough common ones to catch realistic typos without noise. */
var SK_KNOWN_ITEMS = Object.keys(_ITEM_COLORS).concat([
    'stick','string','feather','egg','snowball','ender_pearl','blaze_rod',
    'netherite_ingot','emerald_block','diamond_block','gold_block','iron_block',
    'tnt','obsidian','bedrock','water_bucket','lava_bucket','milk_bucket',
    'potion','splash_potion','shield','elytra','totem_of_undying','name_tag',
    'lead','saddle','map','spyglass','firework_rocket','bone','wheat','carrot',
    'potato','wheat_seeds','melon','pumpkin','cake','cookie','mushroom_stew',
    'golden_carrot','rabbit_stew','iron_ingot','gold_ingot','copper_ingot',
    'netherite_scrap','raw_iron','raw_gold','raw_copper','leather','flint',
    'flint_and_steel','shears','fishing_rod','trident','crossbow','bow','arrow',
    'spectral_arrow','tipped_arrow','glass_bottle','experience_bottle',
    'brewing_stand','cauldron','anvil','enchanting_table','bookshelf','ladder',
    'torch','redstone_torch','lantern','soul_lantern','campfire','bell',
    'lectern','jukebox','note_block','observer','piston','sticky_piston',
    'dispenser','dropper','hopper','comparator','repeater','tripwire_hook',
    'target','lodestone','respawn_anchor','end_crystal','dragon_egg',
    'shulker_box','ender_chest','barrel','smoker','blast_furnace','grindstone',
    'stonecutter','loom','cartography_table','fletching_table','smithing_table',
    'composter','beehive','honeycomb','honey_bottle','apple','golden_apple',
    'bread','diamond_sword','iron_sword','wooden_sword','stone_sword',
    'golden_sword','netherite_sword','diamond_pickaxe','iron_pickaxe',
    'diamond_axe','iron_axe','diamond_helmet','diamond_chestplate',
    'diamond_leggings','diamond_boots','iron_helmet','leather_helmet',
    'bucket','sand','gravel','netherrack','end_stone','sponge','ice',
    'packed_ice','blue_ice','snow','snow_block','clay','brick','nether_brick',
    'cobblestone','mossy_cobblestone','bricks','sandstone','quartz_block',
    'pumpkin_pie','player_head','skeleton_skull','wither_skeleton_skull',
]);
var SK_KNOWN_WORDS = [
    'name','score','level','coins','points','health','team','kills','deaths',
    'balance','money','rank','prefix','message','player','coin','gold',
    'lives','exp','experience','mana','energy','timer','cooldown','warp',
    'home','kit','tag','title','subtitle','actionbar','wins','losses',
    'streak','votes','playtime','joindate','uuid','username',
];
var SK_KNOWN_ENCHANTS = [
    'sharpness','smite','bane_of_arthropods','knockback','fire_aspect','looting',
    'sweeping_edge','efficiency','silk_touch','unbreaking','fortune','power',
    'punch','flame','infinity','luck_of_the_sea','lure','loyalty','impaling',
    'riptide','channeling','multishot','quick_charge','piercing','mending',
    'curse_of_binding','curse_of_vanishing','protection','fire_protection',
    'feather_falling','blast_protection','projectile_protection','respiration',
    'aqua_affinity','thorns','depth_strider','frost_walker','soul_speed',
    'swift_sneak',
];
var SK_KNOWN_POTION_EFFECTS = [
    'speed','slowness','haste','mining_fatigue','strength','instant_health',
    'instant_damage','jump_boost','nausea','regeneration','resistance',
    'fire_resistance','water_breathing','invisibility','blindness',
    'night_vision','hunger','weakness','poison','wither','health_boost',
    'absorption','saturation','glowing','levitation','luck','unluck',
    'slow_falling','conduit_power','dolphins_grace','bad_omen',
    'hero_of_the_village','darkness',
];
/* Skript's own language keywords (effects/conditions/structure words) — same idea as the
   item/enchant/potion lists: a curated fallback, later expanded from the real, open-source
   SkriptLang english.lang file so we don't have to hand-maintain every word ourselves. */
var SK_KNOWN_SKRIPT_WORDS = [
    'on','command','function','options','trigger','permission','description',
    'aliases','cooldown','usage','executable','if','else','while','loop',
    'exit','stop','return','wait','broadcast','send','set','add','remove',
    'delete','clear','reset','teleport','give','take','drop','spawn','kill',
    'heal','damage','feed','cancel','enchant','format','open','close',
    'create','parse','event','arg','player','world','location','block',
    'item','message','chance','random','chat','join','quit','death',
    'respawn','click','interact','move','chest','gui','inventory','slot',
    'sign','entity','projectile','potion','apply','remove','make','force',
    'push','launch','strike','lightning','explode','ignite','extinguish',
    'freeze','thaw','sound','play','stop','effect','particle','tab',
    'scoreboard','sidebar','holo','hologram','npc','region','permission',
    'economy','balance','shop','warp','home','kit','vault','placeholder',
];

/* Classic edit-distance (Levenshtein) — small strings only, used for typo suggestions. */
function _skLevenshtein(a, b){
    a = String(a); b = String(b);
    var m = a.length, n = b.length;
    if(m === 0) return n;
    if(n === 0) return m;
    var prev = new Array(n + 1), cur = new Array(n + 1);
    for(var j = 0; j <= n; j++) prev[j] = j;
    for(var i = 1; i <= m; i++){
        cur[0] = i;
        for(j = 1; j <= n; j++){
            var cost = a.charAt(i - 1) === b.charAt(j - 1) ? 0 : 1;
            cur[j] = Math.min(prev[j] + 1, cur[j - 1] + 1, prev[j - 1] + cost);
        }
        var tmp = prev; prev = cur; cur = tmp;
    }
    return prev[n];
}
function _skClosestWord(word, dict, maxDist){
    var best = null, bestDist = maxDist + 1;
    for(var i = 0; i < dict.length; i++){
        if(Math.abs(dict[i].length - word.length) > maxDist) continue;
        var d = _skLevenshtein(word, dict[i]);
        if(d < bestDist){ bestDist = d; best = dict[i]; }
    }
    return bestDist <= maxDist ? best : null;
}

/* Parses a single already-extracted block of Skript lines (e.g. a command's trigger body) for any
   "open ... gui/inventory ..." effects, returning the GUIs it opens (usually zero or one).
   `opts`/`argVals` (optional) let titles, item names, and lore resolve %placeholders% and
   {variables} the same way chat text does, so GUI previews show realistic sample values. */
function _skParseGuiFromBlock(blockLines, opts, argVals){
    var guis = [];
    var current = null;
    opts = opts || {};

    function resolve(s){
        if(!s) return s;
        try { return _skResolvePreviewText(s, opts, argVals); } catch(e){ return s; }
    }

    blockLines.forEach(function(line){
        var t = _skStripComment(line).trim();
        if(!t) return;

        var m1 = t.match(/^(?:open|create|make|show)\s+(?:a\s+|the\s+)?(?:virtual\s+)?(?:chest\s+)?(?:gui|inventory)\s+with\s+(?:size\s+)?(\d+)\s*(?:rows?|slots?)?\s+named\s+"([^"]*)"/i);
        if(!m1) m1 = t.match(/^(?:open|create|make|show)\s+(?:a\s+|the\s+)?chest\s+with\s+(?:size\s+)?(\d+)\s*(?:rows?|slots?)?\s+named\s+"([^"]*)"/i);
        if(m1){
            var rowsNum = parseInt(m1[1], 10) || 3;
            if(rowsNum > 6) rowsNum = Math.ceil(rowsNum / 9);
            current = { title: _skStripMcCodes(resolve(m1[2])), rows: Math.max(1, Math.min(rowsNum, 6)), slots: {} };
            guis.push(current);
            return;
        }

        var m2 = t.match(/^open\s+(?:a\s+|the\s+)?(hopper|dropper)\s+(?:gui|inventory)\s*(?:named\s+"([^"]*)")?/i);
        if(m2){
            var isDropper = m2[1].toLowerCase() === 'dropper';
            current = { title: _skStripMcCodes(resolve(m2[2]) || (m2[1].charAt(0).toUpperCase() + m2[1].slice(1))), rows: isDropper ? 3 : 1, cols: isDropper ? 3 : 5, slots: {} };
            guis.push(current);
            return;
        }

        if(!current) return;

        /* Peel off a trailing "with lore \"X\"" clause before matching the slot/item/name
           so lore text doesn't get swallowed by the old catch-all and is instead captured
           and shown (with placeholders resolved) in the slot tooltip. */
        var lineLore = null;
        var tForSlot = t;
        var mLoreTail = tForSlot.match(/\s+with\s+lore\s+"([^"]*)"/i);
        if(mLoreTail){ lineLore = mLoreTail[1]; tForSlot = tForSlot.slice(0, mLoreTail.index) + tForSlot.slice(mLoreTail.index + mLoreTail[0].length); }

        var ms = tForSlot.match(/^(?:format|set)\s+slot\s+(\d+)\s+of\s+\S.*?\s+(?:with|to)\s+([a-z][\w \-]*?)(?:\s+named\s+"([^"]*)")?(?:\s+to\s+(?:close|nothing|cancel).*)?$/i);
        if(!ms) ms = tForSlot.match(/^add\s+([a-z][\w \-]*?)\s+to\s+slot\s+(\d+)\s+of\s+/i);
        if(ms){
            var slotN, itemRaw, nameRaw;
            if(/^add/i.test(tForSlot)){ slotN = parseInt(ms[2], 10); itemRaw = ms[1]; nameRaw = null; }
            else { slotN = parseInt(ms[1], 10); itemRaw = ms[2]; nameRaw = ms[3]; }
            var item = itemRaw.trim().toLowerCase().replace(/\s+/g, '_');
            var name = nameRaw ? resolve(nameRaw) : item.replace(/_/g, ' ');
            current.slots[slotN] = { item: item, name: name, lore: lineLore ? resolve(lineLore) : null };
        }
    });

    return guis.filter(function(g){ return g.rows > 0; });
}

/* Walks the pipe-separated fallback URL list stored in data-sk-srcs.
   Called by the onerror attribute on every item <img>. When all sources
   are exhausted it hides the <img> and reveals the sibling badge div. */
/* Must be on window — called from onerror="" attributes which only see global scope,
   not the enclosing IIFE. */
window._skImgError = function(el){
    var srcs = (el.dataset.skSrcs || '').split('|').filter(Boolean);
    var idx  = parseInt(el.dataset.skIdx || '0', 10);
    if(idx < srcs.length){
        el.dataset.skIdx = idx + 1;
        el.src = srcs[idx];
    } else {
        el.style.display = 'none';
        if(el.nextElementSibling) el.nextElementSibling.style.display = 'flex';
    }
};

/* Minecraft item sprite CDNs — tried in order by _skImgError until one loads.
   1) mc-heads.net              — purpose-built item sprite API.
   2) GitHub raw (Inventive) item path — 1.21 branch, direct PNG.
   3) GitHub raw (Inventive) block path — block-only items (tnt, piston…).
   4) mcasset.cloud item path  — secondary CDN, 1.21.4 textures.
   5) mcasset.cloud block path — second block fallback.
   6) Colored letter-badge rendered in JS — always succeeds. */
var _GH_RAW   = 'https://raw.githubusercontent.com/InventivetalentDev/minecraft-assets/1.21/assets/minecraft/textures';
var _MC_CLOUD = 'https://mcasset.cloud/1.21.4/assets/minecraft/textures';

/* Returns the <img> + fallback-badge HTML for one item slot.
   The <img> starts at mc-heads; _skImgError() steps through the
   data-sk-srcs list on each failure until something loads or the
   badge is shown. */
function _skItemImgTag(itemKey, badgeAbbrev, badgeColor){
    var primary = 'https://mc-heads.net/item/' + encodeURIComponent(itemKey);
    /* Pipe-separated fallback list — no quotes inside so the attribute is safe */
    var srcs = [
        _GH_RAW   + '/item/'  + itemKey + '.png',
        _GH_RAW   + '/block/' + itemKey + '.png',
        _MC_CLOUD + '/item/'  + itemKey + '.png',
        _MC_CLOUD + '/block/' + itemKey + '.png'
    ].join('|');
    var abbrev = badgeAbbrev || itemKey.split('_').map(function(p){ return p[0]||''; }).join('').toUpperCase().slice(0,2);
    var color  = badgeColor  || _ITEM_COLORS[itemKey] || '#6b7280';
    return '<img class="mlp-sk-gui-slot-icon" src="' + primary + '" alt=""' +
               ' data-sk-srcs="' + srcs + '" data-sk-idx="0"' +
               ' onerror="_skImgError(this)">' +
           '<div class="mlp-sk-gui-slot-badge" style="display:none;background:' + color + '">' + _escHtml(abbrev) + '</div>';
}


/* Builds the inline HTML for one chest-GUI window (used for console command previews).
   guiTitle is duplicated into a data attribute on every filled slot so a later click can be
   matched back to the right "on click ..." handler for that specific inventory. */
function _skBuildGuiHtml(gui){
    var cols = gui.cols || 9;
    var total = gui.rows * cols;
    var titleAttr = _escHtml(_skStripMcCodes(gui.title || 'Chest'));
    var html = '<div class="mlp-sk-gui-window">' +
        '<div class="mlp-sk-gui-titlebar">' + _mcRenderColored(gui.title || 'Chest') + '</div>' +
        '<div class="mlp-sk-gui-grid" style="grid-template-columns:repeat(' + cols + ',32px)">';
    for(var i = 0; i < total; i++){
        var slotData = gui.slots[i];
        if(slotData){
            var ttHtml = '<div class="mlp-sk-tt-name">' + _mcRenderColored(slotData.name) + '</div>';
            if(slotData.lore) ttHtml += '<div class="mlp-sk-tt-lore">' + _mcRenderColored(slotData.lore) + '</div>';
            ttHtml += '<div class="mlp-sk-tt-slot">slot ' + i + '</div>';
            html += '<div class="mlp-sk-gui-slot mlp-sk-slot-filled" data-sk-slot="' + i + '" ' +
                    'data-sk-gui-title="' + titleAttr + '" data-sk-item="' + _escHtml(slotData.item) + '" ' +
                    'data-sk-name="' + _escHtml(_skStripMcCodes(slotData.name)) + '" title="Click to interact">' +
                _skItemImgTag(slotData.item) +
                '<div class="mlp-sk-gui-slot-tooltip">' + ttHtml + '</div>' +
            '</div>';
        } else {
            html += '<div class="mlp-sk-gui-slot"></div>';
        }
    }
    html += '</div></div>';
    return html;
}

/* ── Player inventory preview ───────────────────────────────────────────────────────────
   Accepts {inv:[{item,name,count}]} (from `give`) and
   {armorMap:{helmet/chestplate/leggings/boots:{item,name}}}.
   Items fill slots 0–8 (hotbar) then 9–35 (main), matching Minecraft. */
function _skBuildInventoryHtml(invItems, armorMap){
    var slots = {};
    var fillOrder = [0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,
                     18,19,20,21,22,23,24,25,26,27,28,29,30,31,32,33,34,35];
    var nextFill = 0;
    var overflowCount = 0;
    invItems.forEach(function(gi){
        if(nextFill >= fillOrder.length){ overflowCount++; return; }
        slots[fillOrder[nextFill++]] = gi;
    });

    function renderSlot(idx, data, extraCls, armorLabel){
        var cls = 'mlp-sk-inv-slot' + (data ? ' filled' : '') + (extraCls ? ' ' + extraCls : '');
        var inner = '';
        if(armorLabel && !data){
            inner += '<span class="mlp-sk-inv-armor-slot-label">' + _escHtml(armorLabel) + '</span>';
        }
        if(data){
            var tipHtml = '<div class="mlp-sk-tt-name">' + _mcRenderColored(data.name) + '</div>';
            if(data.lore) tipHtml += '<div class="mlp-sk-tt-lore">' + _mcRenderColored(data.lore) + '</div>';
            if(data.enchant) tipHtml += '<div class="mlp-sk-tt-lore">' + _mcRenderColored(data.enchant) + '</div>';
            tipHtml += '<div class="mlp-sk-tt-slot">' + (idx !== undefined ? 'slot ' + idx + ' · ' : '') + 'L/R click</div>';
            inner +=
                _skItemImgTag(data.item) +
                (data.count > 1 ? '<span class="mlp-sk-inv-slot-count">' + data.count + '</span>' : '') +
                '<div class="mlp-sk-inv-slot-tooltip">' + tipHtml + '</div>';
            /* data attrs for click handler lookup */
            var dataAttrs = ' data-sk-item="' + _escHtml(data.item) + '"' +
                            ' data-sk-inv-name="' + _escHtml(_skStripMcCodes(data.name)) + '"' +
                            (idx !== undefined ? ' data-sk-inv-slot="' + idx + '"' : ' data-sk-inv-armor="' + _escHtml(armorLabel||'') + '"');
            return '<div class="' + cls + '"' + dataAttrs + '>' + inner + '</div>';
        }
        return '<div class="' + cls + '">' + inner + '</div>';
    }

    /* Armor column */
    var armorOrder = ['helmet','chestplate','leggings','boots'];
    var armorAbbr  = {helmet:'H', chestplate:'C', leggings:'L', boots:'B'};
    var armorHtml  = '<div class="mlp-sk-inv-armor"><div class="mlp-sk-inv-armor-label">Armor</div>';
    armorOrder.forEach(function(sl){
        armorHtml += renderSlot(undefined, armorMap[sl]||null, '', armorAbbr[sl]);
    });
    armorHtml += '</div>';

    /* Main inventory rows (slots 9–35) */
    var mainHtml = '<div class="mlp-sk-inv-main-grid">';
    for(var s = 9; s <= 35; s++) mainHtml += renderSlot(s, slots[s]||null, '');
    mainHtml += '</div>';

    /* Hotbar (slots 0–8) */
    var hotbarHtml = '<div class="mlp-sk-inv-hotbar-grid">';
    for(var h = 0; h <= 8; h++) hotbarHtml += renderSlot(h, slots[h]||null, 'hotbar-active');
    hotbarHtml += '</div>';

    return '<div class="mlp-sk-inv-window">' +
        '<div class="mlp-sk-inv-titlebar">Player Inventory' +
            (overflowCount > 0 ? ' <span style="color:#6b7280;font-weight:400">(+' + overflowCount + ' more not shown)</span>' : '') +
        '</div>' +
        '<div class="mlp-sk-inv-body">' + armorHtml +
            '<div class="mlp-sk-inv-right">' +
                mainHtml +
                '<div class="mlp-sk-inv-divider"></div>' +
                '<div class="mlp-sk-inv-hotbar-label">— Hotbar —</div>' +
                hotbarHtml +
            '</div>' +
        '</div></div>';
}

/* ── Inventory item click simulation ───────────────────────────────────────────────
   When the user left- or right-clicks a slot in the player inventory preview,
   we search the script for matching Skript click-event blocks and simulate them.

   Supported event patterns (right or left):
     on right click:                          (generic; checks held-item condition)
     on right click with <item>:              (item-specific, no condition needed)
     on right click with <item> in hand:
     on right click on <item>:                (block right-click)
     on player right click:
   Same patterns with 'left click'.

   Inside a generic 'on right/left click:' block, the following conditions
   are evaluated to match the clicked item:
     if player's held item is <item>:
     if player's tool is <item>:
     if player holds <item>:
     if player is holding <item>:
     if event-item is <item>: */

function _skFindInventoryClickHandler(code, itemName, clickType){
    /* clickType: 'right' | 'left' */
    var lines  = code.split('\n');
    var ct     = (clickType || 'right').toLowerCase();
    var item   = (itemName || '').toLowerCase().replace(/\s+/g, '_');
    /* Also accept space-form name (e.g. 'diamond sword') */
    var itemSp = item.replace(/_/g, ' ');

    /* Helper: does a condition line mention the held item? */
    function condMatchesItem(cline){
        var lc = cline.toLowerCase();
        return lc.indexOf(item) !== -1 || lc.indexOf(itemSp) !== -1;
    }

    var results = [];
    for(var i = 0; i < lines.length; i++){
        var t = _skStripComment(lines[i]).trim();
        var ind = _skIndentOf(lines[i]);
        if(ind !== 0) continue;  /* only top-level events */

        /* Pattern A: 'on [player] right/left click [with <item> [in hand]]:' */
        var mA = t.match(new RegExp(
            '^on\\s+(?:player\\s+)?' + ct + '\\s+click(?:\\s+with\\s+([a-z][a-z0-9 _\\-]*))?(?:\\s+in\\s+hand)?\\s*:\\s*$', 'i'));
        /* Pattern B: 'on right/left click on <item>:' */
        var mB = !mA && t.match(new RegExp(
            '^on\\s+' + ct + '\\s+click\\s+on\\s+([a-z][a-z0-9 _\\-]*)\\s*:\\s*$', 'i'));

        if(!mA && !mB) continue;

        var eventItem = ((mA && mA[1]) || (mB && mB[1]) || '').trim().toLowerCase().replace(/\s+/g, '_');
        var isGeneric = !eventItem;

        /* If the event names a specific item, it must match */
        if(!isGeneric && eventItem !== item && eventItem !== itemSp.replace(/ /g,'_')) continue;

        var body = _skExtractBlockAfter(lines, i, ind);

        if(isGeneric){
            /* For generic click events, check whether the body has a held-item condition
               that mentions our item — or has no item condition at all (applies to any item). */
            var hasItemCond = false, mentionsOurItem = false;
            var heldItemRe = /\b(?:held item|tool|holds|holding|event-item)\b/i;
            for(var j = 0; j < body.length; j++){
                var bt = _skStripComment(body[j]).trim();
                if(heldItemRe.test(bt)){ hasItemCond = true; if(condMatchesItem(bt)) mentionsOurItem = true; }
            }
            /* Skip if the block explicitly checks held item but it's a different item */
            if(hasItemCond && !mentionsOurItem) continue;
        }

        results.push(body);
    }
    return results;  /* array of matching trigger bodies */
}

/* ── Block break/place event simulation ────────────────────────────────────────────
   When the player actually breaks or places a block inside the "View on Minecraft"
   3D preview, we search the script for a matching Skript `on break:`/`on place:`
   event and simulate it, same as chat/click/command triggers do elsewhere.

   Supported event patterns (eventType: 'break' | 'place'):
     on break:                          (generic — fires for any block)
     on break of <block>:               (block-specific, e.g. "on break of stone:")
     on block break [of <block>]:
     on place:  /  on placing:  /  on build:  /  on building:
     on place of <block>:  /  on build of <block>:
   Inside a generic block, an optional narrowing condition is honoured:
     if event-block is <block>:
     if the block is <block>: */
function _skFindBlockEventHandler(code, eventType, blockType){
    var lines = code.split('\n');
    var isBreak = eventType === 'break';
    var evRe = isBreak
        ? /^on\s+(?:block\s+)?break(?:ing)?(?:\s+of\s+([a-z][a-z0-9 _\-]*))?\s*:\s*$/i
        : /^on\s+(?:block\s+)?(?:place|placing|build|building)(?:\s+of\s+([a-z][a-z0-9 _\-]*))?\s*:\s*$/i;

    var type   = (blockType || '').toLowerCase().replace(/\s+/g, '_');
    var typeSp = type.replace(/_/g, ' ');

    var results = [];
    for(var i = 0; i < lines.length; i++){
        var t   = _skStripComment(lines[i]).trim();
        var ind = _skIndentOf(lines[i]);
        if(ind !== 0) continue; /* only top-level events */

        var m = t.match(evRe);
        if(!m) continue;

        var evBlock   = (m[1] || '').trim().toLowerCase().replace(/\s+/g, '_');
        var isGeneric = !evBlock;

        /* If the event names a specific block, it must match */
        if(!isGeneric && evBlock !== type && evBlock !== typeSp.replace(/ /g, '_')) continue;

        var body = _skExtractBlockAfter(lines, i, ind);

        if(isGeneric){
            /* For generic break/place events, check whether the body narrows to a
               specific block via an "event-block"/"the block" condition — skip if it
               names a different block than the one actually broken/placed. */
            var hasBlockCond = false, mentionsOurBlock = false;
            var blockCondRe = /\b(?:event-block|the\s+block|block)\b\s+(?:is|=)\b/i;
            for(var j = 0; j < body.length; j++){
                var bt = _skStripComment(body[j]).trim();
                if(blockCondRe.test(bt)){
                    hasBlockCond = true;
                    var btl = bt.toLowerCase();
                    if(btl.indexOf(type) !== -1 || btl.indexOf(typeSp) !== -1) mentionsOurBlock = true;
                }
            }
            if(hasBlockCond && !mentionsOurBlock) continue;
        }

        results.push(body);
    }
    return results; /* array of matching trigger bodies */
}

/* Runs every matching `on break:`/`on place:` handler for the given block type, printing
   the result to the console the same way other simulated events do. Returns whether any
   handler executed "cancel event" — the caller uses this to decide whether the block
   actually breaks/gets placed in the 3D preview. */
function _skHandleBlockAction(eventType, blockType, displayName){
    var code = skEditor ? skEditor.getValue() : '';
    var opts = _skParseOptions(code);
    var handlers = _skFindBlockEventHandler(code, eventType, blockType);
    if(!handlers.length) return { ran: false, cancelled: false };

    var label = (eventType === 'break' ? 'Broke ' : 'Placed ') + _escHtml(displayName || blockType);
    appendSkOutputHTML(
        '<span class="mlp-sk-console-echo"><span class="mlp-sk-console-echo-prompt">&gt;</span> ' + label + '</span>',
        'mlp-sk-console-echo-line'
    );

    var cancelled = false;
    try {
        handlers.forEach(function(block){
            var result = _skSimulateBlock(block, opts, { 'event-block': blockType, 'block': blockType });
            if(result.cancelled) cancelled = true;
            _skPrintConsoleResult(result);
            var guis = _skParseGuiFromBlock(block, opts, {});
            guis.forEach(function(g){ appendSkOutputHTML(_skBuildGuiHtml(g), 'mlp-sk-out-guiline'); });
        });
    } catch(err){
        appendSkOutput('Console error: ' + err.message, 'mlp-sk-out-err');
    }
    return { ran: true, cancelled: cancelled };
}

/* Simulates a left or right click on an inventory item and prints the result. */
function _skHandleInvSlotClick(slotIdx, itemName, displayName, clickType){
    var code = skEditor ? skEditor.getValue() : '';
    var opts = _skParseOptions(code);
    var ct   = clickType === 'right' ? 'right' : 'left';
    var label = (ct === 'right' ? 'RMB' : 'LMB') + ' on ' + _escHtml(displayName || itemName);
    if(slotIdx !== undefined) label += ' (slot ' + slotIdx + ')';

    appendSkOutputHTML(
        '<span class="mlp-sk-console-echo"><span class="mlp-sk-console-echo-prompt">&gt;</span> '
        + label + '</span>',
        'mlp-sk-console-echo-line'
    );

    try {
        var handlers = _skFindInventoryClickHandler(code, itemName, ct);
        if(!handlers.length){
            appendSkOutput(
                '(no handler found — add an "on ' + ct + ' click:" or "on ' + ct + ' click with ' +
                (itemName||'<item>').replace(/_/g,' ') + ':" block)',
                'mlp-sk-out-info'
            );
            return;
        }
        handlers.forEach(function(block){
            _skPrintConsoleResult(_skSimulateBlock(block, opts, {}));
            var guis = _skParseGuiFromBlock(block, opts, {});
            guis.forEach(function(g){ appendSkOutputHTML(_skBuildGuiHtml(g), 'mlp-sk-out-guiline'); });
        });
    } catch(err){
        appendSkOutput('Console error: ' + err.message, 'mlp-sk-out-err');
    }
}

/* Positions a fixed-position slot tooltip against its slot's live bounding box, clamped to the
   viewport so long item names never get clipped by the sidebar (or any other overflow:auto
   ancestor) — fixed positioning escapes that clipping, but needs real coordinates from JS since
   it can no longer be centered under its slot with pure CSS. */
function _skPositionSlotTooltip(slotEl, tipEl){
    if(!slotEl || !tipEl) return;
    tipEl.classList.add('mlp-sk-tt-visible');
    var margin = 8;
    var slotRect = slotEl.getBoundingClientRect();
    var tipRect  = tipEl.getBoundingClientRect();
    var left = slotRect.left + slotRect.width / 2 - tipRect.width / 2;
    left = Math.max(margin, Math.min(left, window.innerWidth - tipRect.width - margin));
    var top = slotRect.top - tipRect.height - 8;
    if(top < margin) top = slotRect.bottom + 8; /* not enough room above → show below instead */
    tipEl.style.left = left + 'px';
    tipEl.style.top  = top + 'px';
}

/* Delegated hover listener shared by both GUI and inventory slot tooltips. Attached once to the
   output panel; re-renders don't need re-wiring since it works via event delegation. */
function _skWireSlotTooltips(){
    var out = $sk('mlp-sk-output');
    if(!out || out._skTooltipWired) return;
    out._skTooltipWired = true;
    out.addEventListener('mouseover', function(e){
        var slotEl = e.target.closest ? e.target.closest('.mlp-sk-gui-slot.mlp-sk-slot-filled, .mlp-sk-inv-slot.filled') : null;
        if(!slotEl) return;
        var tipEl = slotEl.querySelector('.mlp-sk-gui-slot-tooltip, .mlp-sk-inv-slot-tooltip');
        if(tipEl) _skPositionSlotTooltip(slotEl, tipEl);
    });
    out.addEventListener('mouseout', function(e){
        var slotEl = e.target.closest ? e.target.closest('.mlp-sk-gui-slot.mlp-sk-slot-filled, .mlp-sk-inv-slot.filled') : null;
        if(!slotEl) return;
        if(slotEl.contains(e.relatedTarget)) return;
        var tipEl = slotEl.querySelector('.mlp-sk-gui-slot-tooltip, .mlp-sk-inv-slot-tooltip');
        if(tipEl) tipEl.classList.remove('mlp-sk-tt-visible');
    });
}

/* Delegated listener for inventory slot clicks (left = LMB, right-click = RMB).
   Attached once to the output panel, catches future renders automatically. */
function _skWireInvClicks(){
    var out = $sk('mlp-sk-output');
    if(!out || out._skInvWired) return;
    out._skInvWired = true;
    function handle(e, ct){
        var slotEl = e.target.closest ? e.target.closest('.mlp-sk-inv-slot.filled') : null;
        if(!slotEl) return;
        if(ct === 'right') e.preventDefault();
        var item    = slotEl.getAttribute('data-sk-item');
        var dname   = slotEl.getAttribute('data-sk-inv-name');
        var slotIdx = slotEl.hasAttribute('data-sk-inv-slot')
            ? parseInt(slotEl.getAttribute('data-sk-inv-slot'), 10) : undefined;
        _skHandleInvSlotClick(slotIdx, item, dname, ct);
    }
    out.addEventListener('click',       function(e){ handle(e, 'left');  });
    out.addEventListener('contextmenu', function(e){ handle(e, 'right'); });
}

/* Finds the click-handler body for a given slot inside a given GUI title, supporting the two
   most common Skript click-event phrasings:
   1) "on click on slot N [in ...]:" — a dedicated event per slot.
   2) "on click on inventory:" / "on inventory click:" containing a nested
      "if (the )?clicked slot is N:" / "if slot N is clicked:" conditional.
   Returns null if nothing matches. */
function _skFindGuiClickHandler(code, guiTitle, slotN){
    var lines = code.split('\n');

    for(var i = 0; i < lines.length; i++){
        var t = _skStripComment(lines[i]);

        var mDirect = t.match(/^([ \t]*)on\s+click\s+(?:on|at)\s+slot\s+(\d+)\b/i);
        if(mDirect && parseInt(mDirect[2], 10) === slotN){
            return _skExtractBlockAfter(lines, i, _skIndentOf(lines[i]));
        }

        var mGeneric = t.match(/^([ \t]*)on\s+(?:click\s+on\s+inventory|inventory\s+click)\s*:/i);
        if(mGeneric){
            var body = _skExtractBlockAfter(lines, i, _skIndentOf(lines[i]));
            for(var j = 0; j < body.length; j++){
                var bt = _skStripComment(body[j]);
                var mIf = bt.match(/^([ \t]*)if\s+(?:the\s+)?clicked\s+slot\s+(?:is|=)\s*(\d+)\s*:\s*$/i);
                if(!mIf) mIf = bt.match(/^([ \t]*)if\s+slot\s+(\d+)\s+is\s+clicked\s*:\s*$/i);
                if(mIf && parseInt(mIf[2], 10) === slotN){
                    return _skExtractBlockAfter(body, j, _skIndentOf(body[j]));
                }
            }
        }
    }
    return null;
}

/* Runs when a filled slot inside a rendered GUI is clicked: looks up a matching click handler
   for that slot/title, simulates it, and prints the result (and any GUI it opens) to the console. */
function _skHandleGuiSlotClick(slotN, guiTitle, item, name){
    var code = skEditor ? skEditor.getValue() : '';
    var opts = _skParseOptions(code);

    appendSkOutputHTML(
        '<span class="mlp-sk-console-echo"><span class="mlp-sk-console-echo-prompt">&gt;</span> clicked ' +
            _escHtml(name || item) + ' (slot ' + slotN + ')</span>',
        'mlp-sk-console-echo-line'
    );

    try {
        var handlerBlock = _skFindGuiClickHandler(code, guiTitle, slotN);
        if(!handlerBlock){
            appendSkOutput('(no click handler found — add an "on click on slot ' + slotN + ':" or "if clicked slot is ' + slotN + ':" block)', 'mlp-sk-out-info');
            return;
        }
        _skPrintConsoleResult(_skSimulateBlock(handlerBlock, opts, {}));
        var openedGuis = _skParseGuiFromBlock(handlerBlock, opts, {});
        openedGuis.forEach(function(gui){
            appendSkOutputHTML(_skBuildGuiHtml(gui), 'mlp-sk-out-guiline');
        });
    } catch(err){
        appendSkOutput('Console error: ' + err.message, 'mlp-sk-out-err');
    }
}

/* Delegated click listener for the output panel — catches clicks on any rendered GUI slot,
   wherever it is in the scrollback, without needing to re-wire each time a GUI is rendered. */
function _skWireGuiClicks(){
    var out = $sk('mlp-sk-output');
    if(!out || out._skGuiWired) return;
    out._skGuiWired = true;
    out.addEventListener('click', function(e){
        var slotEl = e.target.closest ? e.target.closest('.mlp-sk-gui-slot.mlp-sk-slot-filled') : null;
        if(!slotEl) return;
        _skHandleGuiSlotClick(
            parseInt(slotEl.getAttribute('data-sk-slot'), 10),
            slotEl.getAttribute('data-sk-gui-title'),
            slotEl.getAttribute('data-sk-item'),
            slotEl.getAttribute('data-sk-name')
        );
    });
}

/* Handles Enter/Run on the unified console input.
   When joined: plain text → chat, /command → run command.
   When not joined: /command → run command (for testing), plain text → prompt to join. */
function _skRunConsoleInput(){
    var input = $sk('mlp-sk-console-input');
    if(!input) return;
    var raw = input.value;
    if(!raw || !raw.trim()){ input.focus(); return; }
    var trimmedRaw = raw.trim();
    var code = skEditor ? skEditor.getValue() : '';
    var opts = _skParseOptions(code);

    /* ── Route plain text when joined → chat ─────────────── */
    if(trimmedRaw.charAt(0) !== '/'){
        /* Auto-detect: if the first word matches a command name, prepend slash */
        var firstWord = trimmedRaw.split(/\s+/)[0];
        if(_skFindCommandMeta(code, firstWord)){
            trimmedRaw = '/' + trimmedRaw;
        } else {
            /* Not a command name → treat as chat */
            input.value = '';
            if(_skServerJoined){
                _skSendServerChat(trimmedRaw);
                input.focus();
            } else {
                appendSkOutput('You need to host a test visual server first to chat. Use the "Host a test visual server" button.', 'mlp-sk-out-warn');
                input.focus();
            }
            return;
        }
    }

    /* ── Slash command ───────────────────────────────────── */
    var parts   = trimmedRaw.slice(1).split(/\s+/);
    var cmdName = parts.shift();

    /* Echo the input */
    appendSkOutputHTML(
        '<span class="mlp-sk-console-echo"><span class="mlp-sk-console-echo-prompt">' +
        _escHtml(_skServerJoined ? _skServerUsername + ' ›' : '>') +
        '</span> ' + _escHtml(trimmedRaw) + '</span>',
        'mlp-sk-console-echo-line'
    );

    /* Built-in /help and /? — only when the user's own script doesn't define its own /help
       (or an alias pointing to it). If it does, fall through to the normal command runner
       below so /help executes the player's script, not the editor's command list. */
    if((cmdName === 'help' || cmdName === '?') && !_skFindCommandMeta(code, cmdName)){
        var allCmds = _skListAllCommands(code);
        if(!allCmds.length){
            appendSkOutput('No commands defined in this script.', 'mlp-sk-out-info');
        } else {
            appendSkOutput('\u2500\u2500 Commands (' + allCmds.length + ') \u2500\u2500', 'mlp-sk-out-ok');
            allCmds.forEach(function(c){
                var permLabel = c.permission
                    ? ' \u00b7 perm: ' + c.permission + ((_skPlayerIsOp || _skPlayerPerms.indexOf(c.permission.toLowerCase()) !== -1) ? ' \u2713' : ' \u2717')
                    : '';
                var aliasLabel = c.aliases.length ? ' (/' + c.aliases.join(', /') + ')' : '';
                var descLabel  = c.description ? ' \u2014 ' + c.description : '';
                appendSkOutput('/' + c.name + aliasLabel + permLabel + descLabel, 'mlp-sk-out-ok');
            });
        }
        input.value = '';
        input.focus();
        return;
    }

    try {
        var meta = _skFindCommandMeta(code, cmdName);
        if(!meta){
            appendSkOutput('Unknown command: /' + cmdName + ' — no matching "command /' + cmdName + '" block in this script. Type /help to list commands.', 'mlp-sk-out-err');
        } else {
            /* ── Permission check (only enforced when joined; free testing when not joined; op bypasses entirely) ── */
            if(meta.permission && _skServerJoined && !_skPlayerIsOp){
                var requiredPerm = meta.permission.trim().toLowerCase();
                if(_skPlayerPerms.indexOf(requiredPerm) === -1){
                    if(meta.permissionMessage){
                        /* Use the script-defined permission message, resolving & color codes */
                        appendSkOutput(typeof _skResolveColorCodes === 'function' ? _skResolveColorCodes(meta.permissionMessage) : meta.permissionMessage, 'mlp-sk-out-err');
                    } else {
                        appendSkOutputHTML(
                            '<span style="color:#f87171;font-size:.77rem;">' +
                            '\u26d4 No permission: <code style="color:#fca5a5;">' + _escHtml(meta.permission) + '</code>' +
                            ' \u2014 add it via the <strong>Permissions</strong> button.' +
                            '</span>',
                            'mlp-sk-out-err'
                        );
                    }
                    input.value = '';
                    input.focus();
                    return;
                }
            } else if(meta.permission && !_skServerJoined){
                /* Not joined — run freely but note the permission requirement */
                appendSkOutput('\u2139 Test mode: skipping permission check (' + meta.permission + '). Host a test visual server to enforce permissions.', 'mlp-sk-out-info');
            }
            /* ── Build argVals ── */
            var argVals = {};
            parts.forEach(function(a, i){
                argVals['arg-' + (i + 1)] = a;
                argVals['arg ' + (i + 1)] = a;
            });
            /* ── Run trigger ── */
            _skPrintConsoleResult(_skSimulateBlock(meta.triggerBlock, opts, argVals));
            /* Sync live HUD stats from any add/remove/set operations in this trigger */
            if(_skServerJoined && _skLiveSbTemplate && _skSyncStatsFromBlock(meta.triggerBlock)){
                _skUpdateLiveHud();
                _skFlashLiveHud();
            }
            var openedGuis = _skParseGuiFromBlock(meta.triggerBlock, opts, argVals);
            openedGuis.forEach(function(gui){
                appendSkOutputHTML(_skBuildGuiHtml(gui), 'mlp-sk-out-guiline');
            });
        }
    } catch(err){
        appendSkOutput('Console error: ' + err.message, 'mlp-sk-out-err');
    }

    input.value = '';
    input.focus();
}

/* Finds send/broadcast/message effects in the code and renders them as colorized chat lines. */
/* ── Output panel (single "output" tab — GUI preview panel removed) ──── */
function _switchOutTab(tab) {
    _skCurrentOutTab = 'output';
    var outEl  = $sk('mlp-sk-output-panel');
    var tabOut = $sk('mlp-sk-tab-output');
    if (outEl) outEl.style.display = '';
    if (tabOut) tabOut.classList.add('mlp-sk-out-tab-active');
}

/* ── Server join / leave simulation ─────────────────────── */

/* Update server UI state (buttons, status indicator, console prompt/placeholder) */
function _skUpdateServerUI(){
    var joinBtn      = $sk('mlp-sk-join-btn');
    var leaveBtn     = $sk('mlp-sk-leave-btn');
    var statusEl     = $sk('mlp-sk-server-status');
    var permsBtn     = $sk('mlp-sk-perms-btn');
    var consoleBar   = $sk('mlp-sk-console-bar');
    var consolePmpt  = $sk('mlp-sk-console-prompt');
    var consoleInp   = $sk('mlp-sk-console-input');
    var consoleRun   = $sk('mlp-sk-console-run');
    var mcViewBtn    = $sk('mlp-sk-mcview-btn');

    if(joinBtn)  joinBtn.style.display  = _skServerJoined ? 'none' : '';
    if(leaveBtn) leaveBtn.style.display = _skServerJoined ? 'inline-flex' : 'none';
    if(permsBtn){
        if(_skServerJoined) permsBtn.classList.add('mlp-sk-btn-shown');
        else permsBtn.classList.remove('mlp-sk-btn-shown');
    }
    if(statusEl){
        if(_skServerJoined){
            statusEl.innerHTML = '<span class="mlp-sk-sv-dot"></span> ' + _escHtml(_skServerUsername);
            statusEl.className = 'mlp-sk-sv-joined';
        } else {
            statusEl.innerHTML = '<span class="mlp-sk-sv-dot"></span> Not connected';
            statusEl.className = '';
        }
    }
    /* Console bar: joined state shows username as prompt, accepts chat + commands */
    if(consoleBar){
        if(_skServerJoined) consoleBar.classList.add('mlp-sk-console-joined');
        else consoleBar.classList.remove('mlp-sk-console-joined');
    }
    /* Op-console: only visible when manually opened via the Console button */
    var opConsole = $sk('mlp-sk-op-console');
    if(opConsole){
        if(_skConsolePanelOpen) opConsole.classList.add('mlp-sk-op-visible');
        else opConsole.classList.remove('mlp-sk-op-visible');
    }
    if(mcViewBtn){
          if(_skServerJoined) mcViewBtn.classList.add('mlp-sk-btn-shown');
          else mcViewBtn.classList.remove('mlp-sk-btn-shown');
      }
      var consoleToggleBtn = $sk('mlp-sk-console-toggle-btn');
    if(consoleToggleBtn){
        if(_skServerJoined) consoleToggleBtn.classList.add('mlp-sk-btn-shown');
        else consoleToggleBtn.classList.remove('mlp-sk-btn-shown');
        if(_skConsolePanelOpen) consoleToggleBtn.classList.add('mlp-sk-console-open');
        else consoleToggleBtn.classList.remove('mlp-sk-console-open');
    }
    if(consolePmpt){
        consolePmpt.textContent = _skServerJoined
            ? _skServerUsername + ' \u203a'
            : '>';
    }
    if(consoleInp){
        consoleInp.placeholder = _skServerJoined
            ? 'Chat or /command\u2026'
            : 'Type a command  e.g. /heal  and press Enter\u2026';
    }
    if(consoleRun){
        consoleRun.textContent = _skServerJoined ? 'Send' : 'Run';
    }
}

/* Open the username prompt modal */
function _skOpenJoinModal(){
    var modal = $sk('mlp-sk-username-modal');
    var field = $sk('mlp-sk-username-field');
    if(!modal) return;
    modal.classList.add('mlp-sk-modal-open');
    if(field){
        field.value = (_skServerUsername && _skServerUsername !== 'Player') ? _skServerUsername : '';
        setTimeout(function(){ field.focus(); }, 80);
    }
}

/* Close the username prompt modal */
function _skCloseJoinModal(){
    var modal = $sk('mlp-sk-username-modal');
    if(modal) modal.classList.remove('mlp-sk-modal-open');
}

/* Scan a list of Skript lines for "set {var::key} to value"
   and return a map of resolved key → value (with %player% replaced). */
function _skExtractVarAssignments(blockLines, username){
    var vars = {};
    (blockLines || []).forEach(function(line){
        var t = line.replace(/#.*$/, '').trim();
        var m = t.match(/^set\s+\{([^}]+)\}\s+to\s+"([^"]*)"/i);
        if(!m) m = t.match(/^set\s+\{([^}]+)\}\s+to\s+(\S+)/i);
        if(m){
            var key = m[1].replace(/%player%/gi, username);
            vars[key] = m[2];
        }
    });
    return vars;
}

/* Find the chat format string from the on chat: event.
   Returns the format string or null if not found. */
function _skFindChatFormat(code){
    var chatBlock = _skFindChatEventTrigger(code);
    if(!chatBlock) return null;
    for(var i = 0; i < chatBlock.length; i++){
        var t = chatBlock[i].replace(/#.*$/, '').trim();
        /* set (the)? (chat)? format ... to "..." */
        var m = t.match(/^set\s+(?:the\s+)?(?:chat\s+)?(?:message\s+)?format\s*(?:of\s+(?:the\s+)?event\s+)?to\s+"([^"]*)"/i);
        if(m) return m[1];
        /* set event-message to "..." */
        var m2 = t.match(/^set\s+(?:event-message|event\s+message)\s+to\s+"([^"]*)"/i);
        if(m2) return m2[1];
    }
    /* Fallback: look for broadcast/send that includes %message% */
    for(var j = 0; j < chatBlock.length; j++){
        var t2 = chatBlock[j].replace(/#.*$/, '').trim();
        var m3 = t2.match(/^(?:broadcast|send)\s+"([^"]*%message%[^"]*)"/i);
        if(m3) return m3[1];
    }
    return null;
}

/* Resolve a chat format string for the given username and message,
   using _skSimVars for {prefix/suffix} lookups. Also emulates Vault-style
   chat placeholders (%player's prefix%, %player's suffix%,
   %player's display name%) the way a real server with Vault + a permissions
   plugin (LuckPerms, PermissionsEx, etc.) would resolve them via chat
   formatting plugins/Skript-Chat-Vault-like addons. */
function _skResolveChatFormat(fmt, username, message){
    if(!fmt) return '&f<' + username + '>&r ' + message;
    var text = fmt;
    /* Resolve {variable::key} references */
    text = text.replace(/\{([^}]+)\}/g, function(full, key){
        var resolved = key.replace(/%player%/gi, username);
        if(_skSimVars.hasOwnProperty(resolved)) return _skSimVars[resolved];
        if(_skSimVars.hasOwnProperty(key)) return _skSimVars[key];
        return ''; /* unresolved var → empty */
    });
    /* Replace %player%, %message%, then other sample values */
    text = text.replace(/%player%/gi, username);
    text = text.replace(/%message%/gi, message);
    text = text.replace(/%([^%]+)%/g, function(full, expr){
        var raw = expr.trim();
        var k = raw.toLowerCase();
        if(MLP_SK_SAMPLE_VALUES.hasOwnProperty(k)) return MLP_SK_SAMPLE_VALUES[k];

        /* Vault-backed "<target>'s prefix/suffix" chat-rank placeholder —
           mirrors what Vault's chat provider (LuckPerms/PEX/etc.) would
           return for the joined player. Prefer a {prefix}/{suffix} value
           the script itself set (e.g. via options: / set {prefix::%player%}
           to "..."), then fall back to the sample VIP rank. */
        var mRank = raw.match(/^(?:colored\s+)?(.+?)'s\s+(prefix|suffix)$/i);
        if(mRank){
            var rankKind = mRank[2].toLowerCase();
            if(_skSimVars.hasOwnProperty(rankKind)) return _skSimVars[rankKind];
            if(_skSimVars.hasOwnProperty(rankKind + '::' + username)) return _skSimVars[rankKind + '::' + username];
            return rankKind === 'prefix' ? '&6[VIP] ' : ' &7Member';
        }

        /* "<target>'s display name" — the player's chat/tab-list name,
           which Vault-aware chat formats commonly nest inside the prefix. */
        var mDisplay = raw.match(/^(?:colored\s+)?(.+?)'s\s+display\s*name$/i);
        if(mDisplay) return username;

        /* "<target>'s (world) name" — plain (uncolored) player name. */
        var mName = raw.match(/^(?:colored\s+)?(.+?)'s\s+name$/i);
        if(mName) return username;

        /* "<target>'s balance" — Vault economy placeholder. */
        var mBal = raw.match(/^(?:colored\s+)?(.+?)'s\s+balance$/i);
        if(mBal) return '1,250$';

        return expr;
    });
    return text;
}

/* Host a test visual server: prompt handled elsewhere; this does the actual join. */
function _skJoinServer(username){
    if(!username || !username.trim()) return;
    username = username.trim().slice(0, 16);
    _skServerJoined   = true;
    _skServerUsername = username;
    _skSimVars        = {};
    _skSessionInv     = [];
    _skMcViewChat     = [];
    _skSessionArmor   = {};
    _skMcViewSelected = 0;
    _skMcViewInvOpen  = false;
    _skMcViewMove     = { x: 50, size: 145, keys: {}, raf: null };

    /* Make %player% resolve to this username everywhere */
    MLP_SK_SAMPLE_VALUES['player']      = username;
    MLP_SK_SAMPLE_VALUES['loop-player'] = username;
    MLP_SK_SAMPLE_VALUES['sender']      = username;

    _skUpdateServerUI();
    _switchOutTab('output');

    var code = skEditor ? skEditor.getValue() : '';
    var opts = _skParseOptions(code);

    /* ── Join message (real Minecraft style) ── */
    appendSkOutputHTML(
        '<span style="color:#ffff55;font-family:var(--mlp-font);font-size:.78rem;display:block;margin:5px 0 3px;">' +
        _escHtml(username) + ' joined the game</span>',
        'mlp-sk-out-info'
    );
    _skMcViewPushChat('<span style="color:#ffff55;">' + _escHtml(username) + ' joined the game</span>');

    /* ── Run on load / script load ── */
    var loadBlocks = _skFindAllEventTriggers(code, 'load|script load|server load');
    loadBlocks.forEach(function(block){
        try {
            appendSkOutput('\u25b8 on load', 'mlp-sk-out-info');
            _skPrintConsoleResult(_skSimulateBlock(block, opts, {}));
            Object.assign(_skSimVars, _skExtractVarAssignments(block, username));
            var loadGuis = _skParseGuiFromBlock(block, opts, {});
            loadGuis.forEach(function(gui){
                appendSkOutputHTML(_skBuildGuiHtml(gui), 'mlp-sk-out-guiline');
            });
        } catch(e){}
    });

    /* ── Run on join / player join ── */
    var joinBlocks = _skFindAllEventTriggers(code, 'join|player join|first join');
    if(!joinBlocks.length && !loadBlocks.length){
        appendSkOutput('(no on join or on load events found in the script)', 'mlp-sk-out-info');
    }
    joinBlocks.forEach(function(block){
        try {
            appendSkOutput('\u25b8 on join', 'mlp-sk-out-info');
            _skPrintConsoleResult(_skSimulateBlock(block, opts, {}));
            Object.assign(_skSimVars, _skExtractVarAssignments(block, username));
            var joinGuis = _skParseGuiFromBlock(block, opts, {});
            joinGuis.forEach(function(gui){
                appendSkOutputHTML(_skBuildGuiHtml(gui), 'mlp-sk-out-guiline');
            });
        } catch(e){}
    });

    /* ── Also scan entire script for prefix/suffix assignments for this player ── */
    try {
        var allLines = code.split('\n');
        Object.assign(_skSimVars, _skExtractVarAssignments(allLines, username));
    } catch(e){}

    /* ── Show live scoreboard HUD ── */
    _skLiveStats = { elo:1000, kills:0, deaths:0, ks:0, online:24,
                     coins:2500, money:2500, points:500,
                     health:20, maxHealth:20, food:20, level:5,
                     ping:42, maxPlayers:80 };
    /* Pre-apply any set/add/remove statements in the join block(s) to starting stats */
    joinBlocks.forEach(function(b){ try{ _skSyncStatsFromBlock(b); } catch(e){} });
    _skShowLiveHud(code);

    /* ── Auto-open the Minecraft visual preview on join ── */
    setTimeout(function(){ _skOpenMcView(); }, 350);
}

/* Leave the server: run on quit events and reset state. */
function _skLeaveServer(){
    if(!_skServerJoined) return;
    var username = _skServerUsername;
    var code = skEditor ? skEditor.getValue() : '';
    var opts = _skParseOptions(code);

    /* ── Run on quit / player quit ── */
    var quitBlocks = _skFindAllEventTriggers(code, 'quit|player quit|leave|player leave|disconnect');
    quitBlocks.forEach(function(block){
        try {
            appendSkOutput('\u25b8 on quit', 'mlp-sk-out-info');
            _skPrintConsoleResult(_skSimulateBlock(block, opts, {}));
        } catch(e){}
    });

    /* ── Leave message (real Minecraft style) ── */
    appendSkOutputHTML(
        '<span style="color:#ffff55;font-family:var(--mlp-font);font-size:.78rem;display:block;margin:5px 0 3px;">' +
        _escHtml(username) + ' left the game</span>',
        'mlp-sk-out-info'
    );
    _skMcViewPushChat('<span style="color:#ffff55;">' + _escHtml(username) + ' left the game</span>');
    _skCloseMcView();

    _skHideLiveHud();
    _skServerJoined   = false;
    _skSimVars        = {};
    _skPlayerPerms    = [];
    _skPlayerIsOp     = false;
    /* Reset sample values back to defaults */
    MLP_SK_SAMPLE_VALUES['player']      = 'Admin';
    MLP_SK_SAMPLE_VALUES['loop-player'] = 'Admin';
    MLP_SK_SAMPLE_VALUES['sender']      = 'Admin';
    _skUpdateServerUI();
}

/* ── Live Scoreboard HUD ────────────────────────────────────────────────────
   Parses the script's sidebar scoreboard definition and shows a persistent
   Minecraft-style HUD on the right of the screen while the player is joined.
   Stats (elo, kills, deaths, online count…) update in real-time.           */

var _skLiveSbTemplate = null; /* { rawTitle:string, rows:[{rawLabel,value}] } */
var _skLiveStats = { elo:1000, kills:12, deaths:4, ks:2, online:24,
                     coins:2500, money:2500, points:500,
                     health:20, maxHealth:20, food:20, level:5,
                     ping:42, maxPlayers:80 };
var _skSbTickTimer = null;

/* Extract raw (unresolved) scoreboard row templates from the script source.
   Supports both syntax variants:
     set score "..." in sidebar of player to N
     set score "..." in scoreboard "name" of loop-player to N
   Also picks up the title from both sidebar and SkoreBoard/scoreboard title lines.
   Scans the full script so every/on-join/every-N-seconds blocks are all included;
   last occurrence per score value wins (every-block overrides on-join). */
function _skParseSbTemplate(code){
    /* Title: sidebar style */
    var titleRe  = /^[\t ]*set\s+name\s+of\s+sidebar\s+of\s+\S.*?\s+to\s+"([^"]*)"/mi;
    /* Title: scoreboard object style — set (display) name/title of scoreboard "X" of player to "..." */
    var titleRe2 = /^[\t ]*set\s+(?:display\s+)?(?:title|name)\s+of\s+scoreboard\s+"[^"]*"\s+of\s+\S.*?\s+to\s+"([^"]*)"/mi;
    /* Rows: sidebar syntax */
    var scoreRe  = /^[\t ]*set\s+score\s+"([^"]*)"\s+in\s+sidebar\s+of\s+\S.*?\s+to\s+(\d+)/gmi;
    /* Rows: scoreboard-object syntax — set score "..." in scoreboard "X" of loop-player to N */
    var scoreRe2 = /^[\t ]*set\s+score\s+"([^"]*)"\s+in\s+scoreboard\s+"[^"]*"\s+of\s+\S.*?\s+to\s+(\d+)/gmi;

    var rawTitle = '';
    var m = code.match(titleRe) || code.match(titleRe2);
    if(m) rawTitle = m[1];

    var seen = {}, sm;
    while((sm = scoreRe.exec(code))  !== null) seen[parseInt(sm[2],10)] = sm[1];
    while((sm = scoreRe2.exec(code)) !== null) seen[parseInt(sm[2],10)] = sm[1];

    var rows = Object.keys(seen).map(function(v){ return { rawLabel:seen[v], value:parseInt(v,10) }; });
    rows.sort(function(a,b){ return b.value - a.value; });
    return rows.length ? { rawTitle:rawTitle, rows:rows } : null;
}

/* Detect the smallest `every N seconds:` / `every N minutes:` interval (in ms)
   used in the script, so the ticker can match it. Defaults to 2000 ms. */
function _skDetectTickInterval(code){
    var best = 2000;
    var re = /^[\t ]*every\s+(\d+(?:\.\d+)?)\s+(second|minute|hour|day|year)s?\s*:/gmi;
    var m;
    var _skTimeUnitMs = { second: 1000, minute: 60000, hour: 3600000, day: 86400000, year: 31536000000 };
    while((m = re.exec(code)) !== null){
        var ms = parseFloat(m[1]) * (_skTimeUnitMs[m[2].toLowerCase()] || 1000);
        if(ms >= 500 && ms < best) best = ms; /* ignore sub-500 ms intervals */
    }
    return best;
}

/* Resolve one raw label string against current live stats. */
function _skResolveSbRow(raw){
    var u = _skServerUsername || 'Player';
    return raw
        /* player / loop-player name */
        .replace(/%(?:loop-)?player%/gi,                              u)
        /* legacy amount-of-players */
        .replace(/%amount\s+of\s+players%/gi,                         String(_skLiveStats.online))
        /* number of all players / online */
        .replace(/%number\s+of\s+(?:all\s+)?players?%/gi,            String(_skLiveStats.online))
        /* max players */
        .replace(/%max\s+players?%/gi,                                String(_skLiveStats.maxPlayers))
        /* colored prefix */
        .replace(/%colored\s+(?:loop-)?player(?:'s|s)?\s+prefix%/gi,  '&6[VIP]')
        /* health */
        .replace(/%health\s+of\s+(?:loop-)?player%/gi,               String(_skLiveStats.health))
        .replace(/%(?:loop-)?player'?s?\s+health%/gi,                 String(_skLiveStats.health))
        /* max health */
        .replace(/%max(?:imum)?\s+health\s+of\s+(?:loop-)?player%/gi, String(_skLiveStats.maxHealth))
        /* food / hunger */
        .replace(/%food(?:\s+level)?\s+of\s+(?:loop-)?player%/gi,    String(_skLiveStats.food))
        .replace(/%(?:loop-)?player'?s?\s+food(?:\s+level)?%/gi,      String(_skLiveStats.food))
        /* level / exp level */
        .replace(/%(?:loop-)?player'?s?\s+(?:exp\s+)?level%/gi,       String(_skLiveStats.level))
        .replace(/%(?:exp\s+)?level\s+of\s+(?:loop-)?player%/gi,      String(_skLiveStats.level))
        /* ping / latency */
        .replace(/%ping\s+of\s+(?:loop-)?player%/gi,                  String(_skLiveStats.ping))
        .replace(/%(?:loop-)?player'?s?\s+ping%/gi,                   String(_skLiveStats.ping))
        /* custom vars */
        .replace(/%\{elo::?%(?:loop-)?player%\}%/gi,                  String(_skLiveStats.elo))
        .replace(/%\{kills::?%(?:loop-)?player%\}%/gi,                String(_skLiveStats.kills))
        .replace(/%\{deaths::?%(?:loop-)?player%\}%/gi,               String(_skLiveStats.deaths))
        .replace(/%\{ks::?%(?:loop-)?player%\}%/gi,                   String(_skLiveStats.ks))
        .replace(/%\{coins::?%(?:loop-)?player%\}%/gi,                String(_skLiveStats.coins))
        .replace(/%\{money::?%(?:loop-)?player%\}%/gi,                String(_skLiveStats.money))
        .replace(/%\{points::?%(?:loop-)?player%\}%/gi,               String(_skLiveStats.points));
}

/* Rebuild and inject the HUD HTML from current _skLiveStats. */
function _skUpdateLiveHud(){
    var el = document.getElementById('mlp-sk-live-sb');
    if(!el || !_skLiveSbTemplate) return;
    var html = '<div class="mlp-sk-livesb-inner">';
    if(_skLiveSbTemplate.rawTitle)
        html += '<div class="mlp-sk-livesb-title">' + _mcRenderColored(_skLiveSbTemplate.rawTitle) + '</div>';
    _skLiveSbTemplate.rows.forEach(function(row){
        var resolved = _skResolveSbRow(row.rawLabel);
        if(!_skStripMcCodes(resolved).trim()){
            html += '<div class="mlp-sk-livesb-spacer"></div>';
        } else {
            html += '<div class="mlp-sk-livesb-row">' + _mcRenderColored(resolved) + '</div>';
        }
    });
    html += '</div>';
    el.innerHTML = html;
}

/* Trigger the yellow-flash animation on all rows (on stat change). */
function _skFlashLiveHud(){
    var el = document.getElementById('mlp-sk-live-sb');
    if(!el) return;
    el.querySelectorAll('.mlp-sk-livesb-row').forEach(function(r){
        r.classList.remove('mlp-sk-livesb-changed');
        void r.offsetWidth; /* force reflow so animation restarts */
        r.classList.add('mlp-sk-livesb-changed');
    });
}

/* Scan a block for add/remove/set-to-0 on stat variables and apply them.
   Returns true if any stat was updated (so the caller can refresh the HUD). */
function _skSyncStatsFromBlock(blockLines){
    var statMap = { elo:'elo', kills:'kills', deaths:'deaths', ks:'ks',
                    coins:'coins', money:'money', points:'points' };
    var changed = false;
    (blockLines || []).forEach(function(line){
        var t = line.replace(/#.*$/, '').trim();
        var base, delta;
        var mAdd = t.match(/^add\s+(\d+)\s+to\s+\{([^}:]+)/i);
        if(mAdd){ base = mAdd[2].trim().toLowerCase(); delta = +mAdd[1]; }
        var mRem = t.match(/^remove\s+(\d+)\s+from\s+\{([^}:]+)/i);
        if(!mAdd && mRem){ base = mRem[2].trim().toLowerCase(); delta = -mRem[1]; }
        var mSet0 = !mAdd && !mRem && t.match(/^set\s+\{([^}:]+)[^}]*\}\s+to\s+0/i);
        if(mSet0){ base = mSet0[1].trim().toLowerCase(); delta = null; }

        if(base && statMap.hasOwnProperty(base)){
            var key = statMap[base];
            _skLiveStats[key] = delta === null ? 0
                : Math.max(0, (_skLiveStats[key] || 0) + delta);
            changed = true;
        }

        /* Direct "set level of player to N" / "set {_level} to N" */
        var mLevel = t.match(/^set\s+(?:(?:exp(?:erience)?\s+)?level\s+of\s+(?:loop-)?player|%?(?:loop-)?player%?'?s?\s+(?:exp(?:erience)?\s+)?level)\s+to\s+(\d+)/i);
        if(!mLevel) mLevel = t.match(/^set\s+\{[^}]*level[^}]*\}\s+to\s+(\d+)/i);
        if(mLevel){ _skLiveStats.level = Math.max(0, parseInt(mLevel[1], 10)); changed = true; }

        /* "give N levels to player" / "add N to level of player" */
        var mAddLevel = t.match(/^(?:give\s+(\d+)\s+(?:exp(?:erience)?\s+)?levels?\s+to|add\s+(\d+)\s+(?:exp(?:erience)?\s+)?levels?\s+to\s+(?:level\s+of\s+)?(?:loop-)?player)/i);
        if(mAddLevel){ var n = parseInt(mAddLevel[1]||mAddLevel[2],10); _skLiveStats.level = Math.max(0, (_skLiveStats.level||0) + n); changed = true; }
    });
    if(changed && _skMcViewOpen) _skRenderMcView();
    return changed;
}

/* Ticker: mirrors `every N seconds: loop all players:` blocks.
   Interval is detected from the script (defaults to 2 s).
   Fluctuates online count, health, hunger, ping realistically. */
function _skStartSbTicker(intervalMs){
    _skStopSbTicker();
    var ms = intervalMs || 2000;
    _skSbTickTimer = setInterval(function(){
        /* Online: ±1 per tick */
        _skLiveStats.online = Math.max(1, Math.min(_skLiveStats.maxPlayers,
            _skLiveStats.online + (Math.random() < .5 ? 1 : -1)));
        /* Health: tiny regen drift toward max, occasional small dip */
        if(_skLiveStats.health < _skLiveStats.maxHealth && Math.random() < .3)
            _skLiveStats.health = Math.min(_skLiveStats.maxHealth, _skLiveStats.health + 1);
        else if(Math.random() < .08)
            _skLiveStats.health = Math.max(1, _skLiveStats.health - 1);
        /* Hunger: slow drain, refills at 0 */
        if(_skLiveStats.food > 0 && Math.random() < .12)
            _skLiveStats.food = Math.max(0, _skLiveStats.food - 1);
        else if(_skLiveStats.food === 0) _skLiveStats.food = 20;
        /* Ping: realistic network jitter ±3–15 ms */
        _skLiveStats.ping = Math.max(5, Math.min(350,
            _skLiveStats.ping + Math.floor((Math.random() * 19) - 9)));
        _skUpdateLiveHud();
    }, ms);
}
function _skStopSbTicker(){ if(_skSbTickTimer){ clearInterval(_skSbTickTimer); _skSbTickTimer = null; } }

/* Show the live HUD: parse template, render, start ticker at the script's interval.
   The floating #mlp-sk-live-sb overlay is suppressed while the embedded MC view is
   open — the scoreboard is shown inside the MC view instead. */
function _skShowLiveHud(code){
    _skLiveSbTemplate = _skParseSbTemplate(code);
    var el = document.getElementById('mlp-sk-live-sb');
    /* Only show the floating HUD when the MC view is NOT open */
    if(el && _skLiveSbTemplate && !_skMcViewOpen){
        _skUpdateLiveHud();
        el.classList.add('mlp-sk-livesb-on');
    } else if(el){
        el.classList.remove('mlp-sk-livesb-on');
    }
    _skStartSbTicker(_skDetectTickInterval(code));
}
/* Hide the live HUD and stop the ticker. */
function _skHideLiveHud(){
    _skStopSbTicker();
    _skLiveSbTemplate = null;
    var el = document.getElementById('mlp-sk-live-sb');
    if(el) el.classList.remove('mlp-sk-livesb-on');
}

    /* ── "View on Minecraft" live preview ────────────────────────
     A compact, purely-visual mock of what the joined player would
     see in-game: sky/grass world, health & hunger, the live sidebar
     scoreboard, a rolling chat feed, and the first 9 hotbar items
     from anything the script has `give`n this session. */

    /* Push a rendered (already-HTML) chat/log line into the rolling
     feed shown inside the Minecraft view, capped to the last 8 lines. */
    function _skMcViewPushChat(html){
      _skMcViewChat.push(html);
      if(_skMcViewChat.length > 8) _skMcViewChat.shift();
      if(_skMcViewOpen) _skRenderMcView();
    }

    /* Renders hearts (health) and drumsticks (hunger) the way the real
     Minecraft HUD shows them -- 10 icons, half-icons when odd. */
    function _skMcViewHeartsHtml(){
      var health = _skLiveStats ? _skLiveStats.health : 20;
      var food   = _skLiveStats ? _skLiveStats.food   : 20;
      function row(value, kind){
          var icons = '';
          for(var i = 0; i < 10; i++){
              var pip = value - i * 2;
              var state = pip >= 2 ? 'full' : (pip === 1 ? 'half' : 'empty');
              icons += '<span class="mlp-sk-mcv-icon mlp-sk-mcv-icon-' + kind + '-' + state + '"></span>';
          }
          return icons;
      }
      /* Hearts on the LEFT, food/hunger on the RIGHT — real Minecraft layout */
      return '<div class="mlp-sk-mcv-hpr">' + row(health, 'heart') + '</div>' +
             '<div class="mlp-sk-mcv-hpr mlp-sk-mcv-hpr-food">' + row(food, 'food') + '</div>';
    }

    /* Renders the first 9 items given this session as a real Minecraft hotbar.
       Each filled slot carries data-sk-item / data-sk-inv-name / data-sk-mcv-slot so the
       delegated click wiring below can look up which item was clicked. */
    function _skMcViewHotbarHtml(){
      var html = '';
      for(var i = 0; i < 9; i++){
          var item = _skSessionInv[i];
          var activeCls = (i === _skMcViewSelected) ? ' active' : '';
          var keyLabel = '<span class="mlp-sk-mcv-slot-key">' + (i + 1) + '</span>';
          if(item){
              var tipHtml = '<div class="mlp-sk-tt-name">' + _mcRenderColored(item.name) + '</div>' +
                            '<div class="mlp-sk-tt-slot">slot ' + (i + 1) + ' &middot; L/R click</div>';
              html += '<div class="mlp-sk-mcv-slot filled' + activeCls + '"' +
                          ' data-sk-mcv-slot="' + i + '"' +
                          ' data-sk-item="' + _escHtml(item.item) + '"' +
                          ' data-sk-inv-name="' + _escHtml(_skStripMcCodes(item.name)) + '">' +
                          keyLabel +
                          _skItemImgTag(item.item) +
                          (item.count > 1 ? '<span class="mlp-sk-mcv-slot-count">' + item.count + '</span>' : '') +
                          '<div class="mlp-sk-inv-slot-tooltip">' + tipHtml + '</div>' +
                      '</div>';
          } else {
              html += '<div class="mlp-sk-mcv-slot' + activeCls + '" data-sk-mcv-slot="' + i + '">' + keyLabel + '</div>';
          }
      }
      return html;
    }

    /* Renders the item currently held in the player's hand -- the item in the selected hotbar
       slot -- so the first-person arm actually holds what's selected, like real Minecraft. */
    function _skMcViewArmItemHtml(){
      var item = _skSessionInv[_skMcViewSelected];
      if(!item) return '';
      return _skItemImgTag(item.item);
    }

    /* Returns {item,name} for whatever is currently held, or null if the selected slot is empty. */
    function _skMcViewHeldItem(){
      return _skSessionInv[_skMcViewSelected] || null;
    }

    /* Renders the centred survival-inventory screen: armor column + player silhouette + a 2x2
       crafting grid (visual only, matching real Minecraft's inventory layout), the 27-slot main
       inventory, and the same 9-slot hotbar mirrored from the bar below. */
    function _skMcViewInventoryHtml(){
      function slotHtml(idx, data, extraCls){
          var cls = 'mlp-sk-mcv-inv-slot' + (data ? ' filled' : '') + (extraCls ? ' ' + extraCls : '');
          if(!data) return '<div class="' + cls + '"' + (idx !== undefined ? ' data-sk-mcv-inv-slot="' + idx + '"' : '') + '></div>';
          var tipHtml = '<div class="mlp-sk-tt-name">' + _mcRenderColored(data.name) + '</div>' +
                        '<div class="mlp-sk-tt-slot">L/R click</div>';
          return '<div class="' + cls + '"' +
                     (idx !== undefined ? ' data-sk-mcv-inv-slot="' + idx + '"' : '') +
                     ' data-sk-item="' + _escHtml(data.item) + '"' +
                     ' data-sk-inv-name="' + _escHtml(_skStripMcCodes(data.name)) + '">' +
                     _skItemImgTag(data.item) +
                     (data.count > 1 ? '<span class="mlp-sk-mcv-inv-slot-count">' + data.count + '</span>' : '') +
                     '<div class="mlp-sk-inv-slot-tooltip">' + tipHtml + '</div>' +
                 '</div>';
      }

      var armorOrder = ['helmet','chestplate','leggings','boots'];
      var armorHtml = '';
      armorOrder.forEach(function(sl){ armorHtml += slotHtml(undefined, _skSessionArmor[sl] || null, 'armor-' + sl); });

      var mainHtml = '';
      for(var s2 = 0; s2 < 27; s2++){
          mainHtml += slotHtml(9 + s2, _skSessionInv[9 + s2] || null);
      }

      var hotbarHtml = '';
      for(var h = 0; h < 9; h++){
          hotbarHtml += slotHtml(h, _skSessionInv[h] || null, h === _skMcViewSelected ? 'hotbar-active' : '');
      }

      var craftHtml = '<div style="display:grid;grid-template-columns:repeat(2,34px);gap:0;">' +
          slotHtml() + slotHtml() + slotHtml() + slotHtml() +
          '</div>';

      var els = $sk('mlp-sk-mcview-invarmor'); if(els) els.innerHTML = armorHtml;
      var elp = $sk('mlp-sk-mcview-invcraft'); if(elp) elp.innerHTML = craftHtml;
      var elg = $sk('mlp-sk-mcview-invgrid');  if(elg) elg.innerHTML = mainHtml;
      var elh = $sk('mlp-sk-mcview-invhotbar');if(elh) elh.innerHTML = hotbarHtml;
    }

    /* Rebuilds all dynamic parts of the Minecraft view from current state. */
    function _skRenderMcView(){
      var nameEl = $sk('mlp-sk-mcview-playername');
      var sbEl   = $sk('mlp-sk-mcview-scoreboard');
      var chatEl = $sk('mlp-sk-mcview-chat');
      var hpEl   = $sk('mlp-sk-mcview-hearts');
      var hbEl   = $sk('mlp-sk-mcview-hotbar');
      var armItemEl = $sk('mlp-sk-mcview-arm-item');
      if(nameEl) nameEl.textContent = _skServerUsername || 'Player';

      if(sbEl){
          if(_skLiveSbTemplate){
              var sbHtml = '<div class="mlp-sk-livesb-inner">';
              if(_skLiveSbTemplate.rawTitle)
                  sbHtml += '<div class="mlp-sk-livesb-title">' + _mcRenderColored(_skLiveSbTemplate.rawTitle) + '</div>';
              _skLiveSbTemplate.rows.forEach(function(row){
                  var resolved = _skResolveSbRow(row.rawLabel);
                  if(!_skStripMcCodes(resolved).trim()){
                      sbHtml += '<div class="mlp-sk-livesb-spacer"></div>';
                  } else {
                      sbHtml += '<div class="mlp-sk-livesb-row">' + _mcRenderColored(resolved) + '</div>';
                  }
              });
              sbHtml += '</div>';
              sbEl.innerHTML = sbHtml;
              sbEl.style.display = '';
          } else {
              sbEl.innerHTML = '';
              sbEl.style.display = 'none';
          }
      }

      if(chatEl){
          chatEl.innerHTML = _skMcViewChat.map(function(line){
              return '<div class="mlp-sk-mcv-chatline">' + line + '</div>';
          }).join('');
      }

      if(hpEl) hpEl.innerHTML = _skMcViewHeartsHtml();
      if(hbEl) hbEl.innerHTML = _skMcViewHotbarHtml();
      if(armItemEl) armItemEl.innerHTML = _skMcViewArmItemHtml();
      /* XP bar + level counter */
      var xpFill  = $sk('mlp-sk-mcview-xpfill');
      var xpLevel = $sk('mlp-sk-mcview-xplevel');
      var lvl = _skLiveStats ? (_skLiveStats.level || 0) : 0;
      if(xpFill){
          var pct = Math.min(100, Math.round((lvl % 30) / 30 * 100));
          xpFill.style.width = pct + '%';
      }
      if(xpLevel){
          xpLevel.textContent = Math.floor(lvl);
          xpLevel.style.display = lvl > 0 ? 'block' : 'none';
      }
      if(_skMcViewInvOpen) _skMcViewInventoryHtml();
    }

    /* Selects a hotbar slot (0-8) as the item held in the player's hand -- mirrors pressing a
       number key or scrolling the wheel in real Minecraft. Re-renders the hotbar + arm only. */
    function _skMcViewSelectSlot(idx){
      if(idx < 0 || idx > 8) return;
      _skMcViewSelected = idx;
      _skRenderMcView();
    }

    /* Briefly applies a swing (left click / attack) or use (right click / use item) animation
       class to the first-person arm, then clears it -- purely visual feedback for clicks. */
    function _skMcViewAnimateArm(kind){
      var arm = $sk('mlp-sk-mcview-arm');
      if(!arm) return;
      arm.classList.remove('mlp-sk-arm-swing', 'mlp-sk-arm-use');
      /* Reflow so re-adding the same class restarts the CSS transition */
      void arm.offsetWidth;
      arm.classList.add(kind === 'right' ? 'mlp-sk-arm-use' : 'mlp-sk-arm-swing');
      if(_skMcViewArmTimer) clearTimeout(_skMcViewArmTimer);
      _skMcViewArmTimer = setTimeout(function(){ arm.classList.remove('mlp-sk-arm-swing', 'mlp-sk-arm-use'); }, 160);
    }

    /* Opens the centred survival-inventory overlay inside the Minecraft view (E key or the
       Inventory button) -- unlike the hotbar, the full inventory legitimately opens centred
       on screen in real Minecraft too. */
    /* ── Death & Respawn ── */
    function _skMcViewShowDeath(){
      if(!_skMcViewOpen || _skMcViewDead) return;
      _skMcViewDead = true;
      _skLiveStats.health = 0;
      _skLiveStats.food = 0;
      _skRenderMcView();
      var screen = $sk('mlp-sk-mcview-deathscreen');
      if(screen) screen.classList.add('mlp-sk-dead');
      /* show score (kills) in death screen */
      var sv = $sk('mlp-sk-mcview-death-score-val');
      if(sv) sv.textContent = _skLiveStats.kills || 0;
      _skMcViewPushChat('<span style="color:#ff5555;">\u2620 ' + _escHtml(_skServerUsername) + ' died.</span>');
    }
    function _skMcViewRespawn(){
      _skMcViewDead = false;
      _skLiveStats.health = 20;
      _skLiveStats.food = 20;
      var screen = $sk('mlp-sk-mcview-deathscreen');
      if(screen) screen.classList.remove('mlp-sk-dead');
      _skMcViewPushChat('<span style="color:#ffff55;">' + _escHtml(_skServerUsername) + ' joined the game</span>');
      var code = skEditor ? skEditor.getValue() : '';
      var opts = _skParseOptions(code);
      var joinBlocks = _skFindAllEventTriggers(code, 'join|player join|connect|player connect');
      joinBlocks.forEach(function(b){ try{ _skSyncStatsFromBlock(b); } catch(e){} });
      _skRenderMcView();
    }

    /* ── Saved locations / teleport system ── */
    function _skMcViewTeleportTo(name){
      var key = (name || '').toLowerCase().trim();
      var loc = _skMcViewLocations[key];
      if(!loc){
        _skMcViewPushChat('<span style="color:#f87171;">Unknown location: &ldquo;' + _escHtml(name) + '&rdquo;. Use /set &lt;name&gt; first.</span>');
        return;
      }
      var m = _skMcViewMove;
      m.x = loc.x; m.size = loc.size;
      var world = $sk('mlp-sk-mcview-world');
      if(world){
        world.style.backgroundSize = m.size + '% auto';
        world.style.backgroundPosition = m.x + '% 42%';
      }
      _skMcViewPushChat('<span style="color:#55ffff;">\u2728 Teleported to &ldquo;' + _escHtml(name) + '&rdquo;.</span>');
    }

    function _skMcViewOpenInventory(){
      if(!_skMcViewOpen) return;
      _skMcViewStopMovement();
      _skMcViewInvOpen = true;
      var el = $sk('mlp-sk-mcview-invscreen');
      if(el) el.classList.add('mlp-sk-mcv-inv-open');
      _skMcViewInventoryHtml();
    }
    function _skMcViewCloseInventory(){
      _skMcViewInvOpen = false;
      var el = $sk('mlp-sk-mcview-invscreen');
      if(el) el.classList.remove('mlp-sk-mcv-inv-open');
    }
    function _skMcViewToggleInventory(){
      if(_skMcViewInvOpen) _skMcViewCloseInventory(); else _skMcViewOpenInventory();
    }

    /* Sends whatever is typed into the Minecraft view's own chat/command bar -- '/' runs it as a
       command through the same command engine the console uses, anything else is sent as chat.
       This is what lets a visitor type real chat and real commands from inside the preview itself. */
    function _skMcViewRunChatInput(){
      var input = $sk('mlp-sk-mcview-chatinput');
      if(!input) return;
      var raw = input.value;
      if(!raw || !raw.trim()) return;
      input.value = '';
      var trimmed = raw.trim();

      if(trimmed.charAt(0) === '/'){
          var code = skEditor ? skEditor.getValue() : '';
          var opts = _skParseOptions(code);
          var parts = trimmed.slice(1).split(/\s+/);
          var cmdName = parts.shift();

          if(cmdName === 'help' || cmdName === '?'){
              var allCmds = _skListAllCommands(code);
              if(!allCmds.length){
                  _skMcViewPushChat('<span style="color:#aaa;">No commands defined in this script.</span>');
              } else {
                  allCmds.forEach(function(c){
                      _skMcViewPushChat('<span style="color:#facc15;">/' + _escHtml(c.name) + '</span>' +
                          (c.description ? ' <span style="color:#ccc;">- ' + _escHtml(c.description) + '</span>' : ''));
                  });
              }
              return;
          }

          try {
              var meta = _skFindCommandMeta(code, cmdName);
              if(!meta){
                  _skMcViewPushChat('<span style="color:#f87171;">Unknown command: /' + _escHtml(cmdName) + '</span>');
                  return;
              }
              if(meta.permission && !_skPlayerIsOp){
                  var requiredPerm = meta.permission.trim().toLowerCase();
                  if(_skPlayerPerms.indexOf(requiredPerm) === -1){
                      _skMcViewPushChat('<span style="color:#f87171;">You do not have permission to use this command.</span>');
                      return;
                  }
              }
              var argVals = {};
              parts.forEach(function(a, i){ argVals['arg-' + (i + 1)] = a; argVals['arg ' + (i + 1)] = a; });
              var result = _skSimulateBlock(meta.triggerBlock, opts, argVals);
              var any = false;
              result.forEach(function(l){
                  if(l.html){ any = true; _skMcViewPushChat(l.html); }
              });
              if(!any) _skMcViewPushChat('<span style="color:#888;">(command ran -- no chat output)</span>');
              _skPrintConsoleResult(result);
              var openedGuis = _skParseGuiFromBlock(meta.triggerBlock, opts, argVals);
              openedGuis.forEach(function(gui){ appendSkOutputHTML(_skBuildGuiHtml(gui), 'mlp-sk-out-guiline'); });
          } catch(err){
              _skMcViewPushChat('<span style="color:#f87171;">Command error: ' + _escHtml(err.message) + '</span>');
          }
          return;
      }

      /* Plain text -> real chat message, same path as the external chat bar. */
      _skSendServerChat(trimmed);
    }

    /* Left/right click delegated on a filled hotbar or inventory slot: selects that slot (if it's
       a hotbar slot) and fires the same "on left/right click" Skript handlers the console-output
       inventory preview already supports, so items are genuinely clickable and interactive here. */
    function _skMcViewHandleSlotClick(e, ct){
      var hbSlot = e.target.closest ? e.target.closest('.mlp-sk-mcv-slot') : null;
      var invSlot = !hbSlot && e.target.closest ? e.target.closest('.mlp-sk-mcv-inv-slot') : null;
      var slotEl = hbSlot || invSlot;
      if(!slotEl) return;
      if(ct === 'right') e.preventDefault();

      if(hbSlot){
          var idx = parseInt(hbSlot.getAttribute('data-sk-mcv-slot'), 10);
          if(!isNaN(idx)) _skMcViewSelectSlot(idx);
      }

      var item = slotEl.getAttribute('data-sk-item');
      if(!item) { _skMcViewAnimateArm(ct); return; }
      var dname = slotEl.getAttribute('data-sk-inv-name');
      _skMcViewAnimateArm(ct);
      _skHandleInvSlotClick(undefined, item, dname, ct);
    }

    /* Click/right-click directly on the game world (sky, ground, or empty air -- not the hotbar,
       chat bar, or inventory) swings/uses whatever item is currently held, the same way clicking
       with an item in hand does in real Minecraft. */
    function _skMcViewHandleWorldClick(e, ct){
      if(e.target.closest && e.target.closest('#mlp-sk-mcview-hotbar, #mlp-sk-mcview-chatbar, #mlp-sk-mcview-invscreen, #mlp-sk-mcview-actions')) return;
      if(ct === 'right') e.preventDefault();
      _skMcViewAnimateArm(ct);
      var held = _skMcViewHeldItem();
      if(held) _skHandleInvSlotClick(_skMcViewSelected, held.item, _skStripMcCodes(held.name), ct);
    }

    /* WASD "movement" -- there's no real 3D world here, just a flat backdrop photo, so walking is
       simulated by panning/zooming that backdrop: W/S zoom the background in/out (feels like
       walking forward/back), A/D pan it left/right (feels like strafing). Runs every frame while
       any of the keys are held, and adds a small footstep bob to the arm + crosshair. */
    function _skMcViewMoveTick(){
      var m = _skMcViewMove;
      var moving = m.keys['w'] || m.keys['a'] || m.keys['s'] || m.keys['d'];
      if(!moving || !_skMcViewOpen){ m.raf = null; return; }
      var speed = 0.6, zoomSpeed = 0.5;
      if(m.keys['w']) m.size = Math.min(210, m.size + zoomSpeed);
      if(m.keys['s']) m.size = Math.max(120, m.size - zoomSpeed);
      if(m.keys['a']) m.x = Math.max(15, m.x - speed);
      if(m.keys['d']) m.x = Math.min(85, m.x + speed);
      var world = $sk('mlp-sk-mcview-world');
      if(world){
          world.style.backgroundSize = m.size + '% auto';
          world.style.backgroundPosition = m.x + '% 42%';
      }
      var arm = $sk('mlp-sk-mcview-arm'), crosshair = $sk('mlp-sk-mcview-crosshair');
      if(arm) arm.classList.add('mlp-sk-mcv-walking');
      if(crosshair) crosshair.classList.add('mlp-sk-mcv-walking');
      m.raf = requestAnimationFrame(_skMcViewMoveTick);
    }
    function _skMcViewSetMoveKey(key, down){
      var m = _skMcViewMove;
      m.keys[key] = down;
      if(down && !m.raf){ m.raf = requestAnimationFrame(_skMcViewMoveTick); }
      if(!m.keys['w'] && !m.keys['a'] && !m.keys['s'] && !m.keys['d']){
          var arm = $sk('mlp-sk-mcview-arm'), crosshair = $sk('mlp-sk-mcview-crosshair');
          if(arm) arm.classList.remove('mlp-sk-mcv-walking');
          if(crosshair) crosshair.classList.remove('mlp-sk-mcv-walking');
      }
    }
    function _skMcViewStopMovement(){
      var m = _skMcViewMove;
      m.keys = {};
      if(m.raf){ cancelAnimationFrame(m.raf); m.raf = null; }
      var arm = $sk('mlp-sk-mcview-arm'), crosshair = $sk('mlp-sk-mcview-crosshair');
      if(arm) arm.classList.remove('mlp-sk-mcv-walking');
      if(crosshair) crosshair.classList.remove('mlp-sk-mcv-walking');
    }

    /* Wires all click/keyboard interaction for the Minecraft view once. Safe to call every time
       the panel is opened -- guarded so listeners are only attached a single time. */
    function _skWireMcViewInteractions(){
      var world = $sk('mlp-sk-mcview-world');
      if(!world || world._skMcvWired) return;
      world._skMcvWired = true;
      world.addEventListener('click', function(e){ _skMcViewHandleWorldClick(e, 'left'); });
      world.addEventListener('contextmenu', function(e){ _skMcViewHandleWorldClick(e, 'right'); });

      var hotbarEl = $sk('mlp-sk-mcview-hotbar');
      if(hotbarEl && !hotbarEl._skMcvWired){
          hotbarEl._skMcvWired = true;
          hotbarEl.addEventListener('click', function(e){ e.stopPropagation(); _skMcViewHandleSlotClick(e, 'left'); });
          hotbarEl.addEventListener('contextmenu', function(e){ e.stopPropagation(); _skMcViewHandleSlotClick(e, 'right'); });
      }
      var invGridEl = $sk('mlp-sk-mcview-invscreen');
      if(invGridEl && !invGridEl._skMcvWired){
          invGridEl._skMcvWired = true;
          invGridEl.addEventListener('click', function(e){
              if(e.target === invGridEl){ _skMcViewCloseInventory(); return; }
              e.stopPropagation();
              _skMcViewHandleSlotClick(e, 'left');
          });
          invGridEl.addEventListener('contextmenu', function(e){ e.stopPropagation(); _skMcViewHandleSlotClick(e, 'right'); });
      }
      var invBtn = $sk('mlp-sk-mcview-inv-btn');
      if(invBtn && !invBtn._skWired){ invBtn._skWired = true; invBtn.addEventListener('click', function(e){ e.stopPropagation(); _skMcViewToggleInventory(); }); }

      /* Hover tooltips for hotbar + inventory-screen slots, same behaviour as the console's
         inline inventory preview (reuses the shared tooltip positioning helper). */
      [hotbarEl, invGridEl].forEach(function(scopeEl){
          if(!scopeEl || scopeEl._skMcvTtWired) return;
          scopeEl._skMcvTtWired = true;
          scopeEl.addEventListener('mouseover', function(e){
              var slotEl = e.target.closest ? e.target.closest('.mlp-sk-mcv-slot.filled, .mlp-sk-mcv-inv-slot.filled') : null;
              if(!slotEl) return;
              var tipEl = slotEl.querySelector('.mlp-sk-inv-slot-tooltip');
              if(tipEl) _skPositionSlotTooltip(slotEl, tipEl);
          });
          scopeEl.addEventListener('mouseout', function(e){
              var slotEl = e.target.closest ? e.target.closest('.mlp-sk-mcv-slot.filled, .mlp-sk-mcv-inv-slot.filled') : null;
              if(!slotEl || slotEl.contains(e.relatedTarget)) return;
              var tipEl = slotEl.querySelector('.mlp-sk-inv-slot-tooltip');
              if(tipEl) tipEl.classList.remove('mlp-sk-tt-visible');
          });
      });

      var chatBar = $sk('mlp-sk-mcview-chatbar');
      var chatInput = $sk('mlp-sk-mcview-chatinput');
      if(chatBar && chatInput && !chatInput._skWired){
          chatInput._skWired = true;
          chatInput.addEventListener('click', function(e){ e.stopPropagation(); });
          chatInput.addEventListener('focus', function(){ chatBar.classList.add('mlp-sk-mcv-chatbar-focus'); var ch = $sk('mlp-sk-mcview-chat'); if(ch) ch.classList.add('mlp-sk-mcv-chat-active'); });
          chatInput.addEventListener('blur',  function(){ chatBar.classList.remove('mlp-sk-mcv-chatbar-focus'); var ch = $sk('mlp-sk-mcview-chat'); if(ch) ch.classList.remove('mlp-sk-mcv-chat-active'); });
          chatInput.addEventListener('keydown', function(e){
              e.stopPropagation();
              if(e.key === 'Enter'){ e.preventDefault(); _skMcViewRunChatInput(); }
              if(e.key === 'Escape'){ e.preventDefault(); chatInput.blur(); }
          });
      }

      if(!window._skMcViewKeyWired){
          window._skMcViewKeyWired = true;
          document.addEventListener('keydown', function(e){
              if(!_skMcViewOpen) return;
              /* Don't steal keys when the user is typing in the code editor or any other text input */
              var activeEl = document.activeElement;
              var inEditorOrInput = activeEl && (
                  activeEl.tagName === 'TEXTAREA' ||
                  activeEl.tagName === 'INPUT' ||
                  activeEl.isContentEditable ||
                  (activeEl.closest && activeEl.closest('.cm-editor, .CodeMirror, [contenteditable]'))
              );
              if(inEditorOrInput) return;
              var input = $sk('mlp-sk-mcview-chatinput');
              var typing = input && document.activeElement === input;
              if(typing){
                  if(e.key === 't' || e.key === 'T' || e.key === '/'){ /* let it type normally */ }
                  return;
              }
              if(e.key >= '1' && e.key <= '9'){ e.preventDefault(); _skMcViewSelectSlot(parseInt(e.key, 10) - 1); return; }
              if(e.key === 'e' || e.key === 'E'){ e.preventDefault(); _skMcViewToggleInventory(); return; }
              if(e.key === 't' || e.key === 'T' || e.key === '/'){
                  e.preventDefault();
                  if(input){ input.focus(); if(e.key === '/') input.value = '/'; }
                  return;
              }
              /* WASD -- handled by 3D world when active; otherwise pan/zoom the flat backdrop */
              if(_skMcWorld) return; /* 3D world has its own key listeners */
              var k = e.key.toLowerCase();
              if(k === 'w' || k === 'a' || k === 's' || k === 'd'){
                  if(!_skMcViewInvOpen){ e.preventDefault(); _skMcViewSetMoveKey(k, true); }
              }
          });
          document.addEventListener('keyup', function(e){
              var k = e.key.toLowerCase();
              if(k === 'w' || k === 'a' || k === 's' || k === 'd'){ _skMcViewSetMoveKey(k, false); }
          });
          window.addEventListener('blur', function(){ _skMcViewStopMovement(); });
      }
    }

    /* Open the "View on Minecraft" preview panel. */
    function _skOpenMcView(){
      var panel = $sk('mlp-sk-mcview-panel');
      if(!panel) return;
      /* Auto-join as "Player" so chat and all features work right away */
      if(!_skServerJoined){
          _skServerJoined   = true;
          _skServerUsername = _skServerUsername || 'Player';
          _skSimVars        = {};
          _skSessionInv     = [];
          _skMcViewChat     = [];
          _skSessionArmor   = {};
          _skMcViewSelected = 0;
          _skMcViewInvOpen  = false;
          MLP_SK_SAMPLE_VALUES['player']      = _skServerUsername;
          MLP_SK_SAMPLE_VALUES['loop-player'] = _skServerUsername;
          MLP_SK_SAMPLE_VALUES['sender']      = _skServerUsername;
          _skUpdateServerUI();
          /* Show "joined the game" message in the MC chat immediately */
          _skMcViewPushChat('<span style="color:#ffff55;">' + _escHtml(_skServerUsername) + ' joined the game</span>');
          /* Run on load / script load events */
          var code2 = skEditor ? skEditor.getValue() : '';
          var opts2 = _skParseOptions(code2);
          var loadBlocks2 = _skFindAllEventTriggers(code2, 'load|script load|server load');
          loadBlocks2.forEach(function(b){ try{ _skSimulateBlock(b, opts2, {}); } catch(e){} });
          var joinBlocks2 = _skFindAllEventTriggers(code2, 'join|player join|connect|player connect');
          joinBlocks2.forEach(function(b){ try{ _skSyncStatsFromBlock(b); } catch(e){} });
          _skShowLiveHud(code2);
      }
      _skMcViewOpen = true;
      _skWireMcViewInteractions();
      _skRenderMcView();
      panel.classList.add('mlp-sk-panel-open');
      /* Delay init by two animation frames so the panel has fully laid out and
         the canvas has real pixel dimensions before Three.js measures them. */
      requestAnimationFrame(function(){
        requestAnimationFrame(function(){ _skInitMcWorld(); });
      });
    }

    /* Close the "View on Minecraft" preview panel.
       Panel is now embedded in output area — only reset state, keep it visible. */
    function _skCloseMcView(){
      _skMcViewOpen = false;
      _skMcViewStopMovement();
      _skMcViewCloseInventory();
      /* Re-initialize so the world keeps rendering in the embedded view */
      setTimeout(function(){ _skOpenMcView(); }, 50);
    }
    
/* ── Permissions panel ───────────────────────────────────── */

/* Re-render the live permission list inside the panel. */
function _skRenderPermsPanel(){
    var list   = $sk('mlp-sk-perms-list');
    var empty  = $sk('mlp-sk-perms-empty');
    var nameEl = $sk('mlp-sk-perms-player-name');
    if(nameEl) nameEl.textContent = (_skServerUsername || 'Player') + (_skPlayerIsOp ? ' (OP)' : '');
    if(!list) return;

    /* Remove existing perm rows (keep the empty notice element) */
    Array.from(list.children).forEach(function(child){
        if(child.id !== 'mlp-sk-perms-empty' && child.id !== 'mlp-sk-perms-op-banner') list.removeChild(child);
    });

    /* OP banner: op bypasses every permission check regardless of the list below */
    var opBanner = $sk('mlp-sk-perms-op-banner');
    if(!opBanner){
        opBanner = document.createElement('div');
        opBanner.id = 'mlp-sk-perms-op-banner';
        opBanner.style.cssText = 'font-size:.75rem;font-weight:700;padding:6px 9px;border-radius:6px;margin-bottom:8px;';
        list.parentNode.insertBefore(opBanner, list);
    }
    if(_skPlayerIsOp){
        opBanner.style.display = '';
        opBanner.style.color = '#93c5fd';
        opBanner.style.background = 'rgba(59,130,246,.12)';
        opBanner.style.border = '1px solid rgba(59,130,246,.4)';
        opBanner.textContent = '\u2605 OP \u2014 bypasses ALL permission checks, regardless of the list below.';
    } else {
        opBanner.style.display = 'none';
    }

    if(!_skPlayerPerms.length){
        if(empty) empty.style.display = '';
        return;
    }
    if(empty) empty.style.display = 'none';

    _skPlayerPerms.forEach(function(perm){
        var row  = document.createElement('div');
        row.className = 'mlp-sk-perm-row';
        var code = document.createElement('code');
        code.textContent = perm;
        var del  = document.createElement('button');
        del.className   = 'mlp-sk-perm-del';
        del.type        = 'button';
        del.textContent = '✕ Remove';
        del.addEventListener('click', function(){ _skRemovePerm(perm); });
        row.appendChild(code);
        row.appendChild(del);
        list.appendChild(row);
    });
}

/* Add a permission node if not already present. */
function _skAddPerm(perm){
    perm = (perm || '').trim().toLowerCase();
    if(!perm) return;
    if(_skPlayerPerms.indexOf(perm) === -1){
        _skPlayerPerms.push(perm);
        _skRenderPermsPanel();
    }
}

/* Remove a permission node. */
function _skRemovePerm(perm){
    var idx = _skPlayerPerms.indexOf(perm);
    if(idx !== -1){
        _skPlayerPerms.splice(idx, 1);
        _skRenderPermsPanel();
    }
}

/* Open the permissions panel (renders current state first). */
function _skOpenPermsPanel(){
    var panel = $sk('mlp-sk-perms-panel');
    if(!panel) return;
    _skRenderPermsPanel();
    panel.classList.add('mlp-sk-panel-open');
    var inp = $sk('mlp-sk-perms-add-input');
    if(inp) setTimeout(function(){ inp.focus(); }, 80);
}

/* Close the permissions panel. */
function _skClosePermsPanel(){
    var panel = $sk('mlp-sk-perms-panel');
    if(panel) panel.classList.remove('mlp-sk-panel-open');
}

/* Send a chat message as the joined player, formatted by on chat: if present. */
function _skSendServerChat(message){
    if(!message || !message.trim()) return;
    if(!_skServerJoined){
        appendSkOutput('You must host a test visual server first. Click "Host a test visual server" above.', 'mlp-sk-out-warn');
        return;
    }
    var msg = message.trim();
    var code = skEditor ? skEditor.getValue() : '';
    var opts = _skParseOptions(code);
    var username = _skServerUsername;

    /* Run on chat: side effects (cancels, sends, etc.) */
    var chatBlock = _skFindChatEventTrigger(code);
    if(chatBlock){
        _skPrintConsoleResult(_skSimulateBlock(chatBlock, opts, { 'message': msg }));
    }

    /* Render the formatted chat line */
    var fmt = _skFindChatFormat(code);
    var rendered = _skResolveChatFormat(fmt, username, msg);
    appendSkOutputHTML(
        '<span class="mlp-sk-chat-preview-line" style="border-left-color:#22c55e44;">' +
            '<span class="mlp-sk-chat-preview-text">' + _mcRenderColored(rendered) + '</span>' +
            '<span class="mlp-sk-chat-preview-target">chat</span>' +
        '</span>',
        'mlp-sk-out-chatline'
    );
    _skMcViewPushChat(_mcRenderColored(rendered));
}


/* ── Save / Export ──────────────────────────────────────── */
/* Dedicated storage key for the csk-default project so it survives
   any overwrites of the shared mlp_projects key by the main plugin. */
var CSK_DEDICATED_KEY = 'mlp_sk_csk_default_project';
function _cskLoadDedicated(){ try{ return JSON.parse(localStorage.getItem(CSK_DEDICATED_KEY)); }catch(e){ return null; } }
function _cskSaveDedicated(obj){ try{ localStorage.setItem(CSK_DEDICATED_KEY, JSON.stringify(obj)); }catch(e){} }

function skSave(){
    if(!_skActiveId) return;
    if(skEditor && _skActiveFile) _skFiles[_skActiveFile] = skEditor.getValue();
    var now = Date.now();
    var patch = {
        skript:     _skFiles[_skActiveFile] || '',
        files:      JSON.parse(JSON.stringify(_skFiles)),
        activeFile: _skActiveFile,
        fileOrder:  _skFileOrder.slice(),
        type:       'skript',
        updated:    now,
    };
    updateProject(_skActiveId, patch);
    /* Also persist to the dedicated key so data is never lost
       if the main plugin overwrites mlp_projects on reload. */
    if(_skActiveId === 'csk-default'){
        var full = getProject('csk-default');
        if(full) _cskSaveDedicated(full);
    }
    _skUnsaved = false;
    var d = new Date(now);
    setSkSave('Saved ' + d.toLocaleTimeString());
    skToast('Project saved', 'succ', 1800);
}

function skExport(){
    if(skEditor && _skActiveFile) _skFiles[_skActiveFile] = skEditor.getValue();
    var code = _skFiles[_skActiveFile] || '';
    var filename = _skActiveFile || 'script.sk';
    var blob = new Blob([code], { type: 'text/plain' });
    var url  = URL.createObjectURL(blob);
    var a    = document.createElement('a');
    a.href   = url; a.download = filename;
    document.body.appendChild(a); a.click();
    setTimeout(function(){ document.body.removeChild(a); URL.revokeObjectURL(url); }, 500);
    skToast('Exported ' + filename, 'succ', 2200);
}

/* ── Copy code ──────────────────────────────────────────── */
function skCopyCode(){
    if(!skEditor) return;
    var code = skEditor.getValue();
    if(!code) return;
    var btn = $sk('mlp-sk-copy-btn');
    var clipSVG = '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>';
    var checkSVG = '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>';
    function flash(){ if(btn){ btn.innerHTML=checkSVG+' Copied!'; btn.style.color='#4ade80'; btn.style.borderColor='#22c55e'; } setTimeout(function(){ if(btn){ btn.innerHTML=clipSVG+' Copy'; btn.style.color=''; btn.style.borderColor=''; } }, 1600); }
    if(navigator.clipboard && navigator.clipboard.writeText){ navigator.clipboard.writeText(code).then(flash).catch(function(){ var ta=document.createElement('textarea'); ta.value=code; ta.style.cssText='position:fixed;opacity:0;top:0;left:0'; document.body.appendChild(ta); ta.select(); try{ document.execCommand('copy'); flash(); }catch(e2){} document.body.removeChild(ta); }); } else { var ta=document.createElement('textarea'); ta.value=code; ta.style.cssText='position:fixed;opacity:0;top:0;left:0'; document.body.appendChild(ta); ta.select(); try{ document.execCommand('copy'); flash(); }catch(e2){} document.body.removeChild(ta); }
}

/* ── Snippets ───────────────────────────────────────────── */
var SK_SNIPPETS = [
    { name: 'on join',       code: 'on join:\n    send "&aWelcome to the server, %player%!" to player' },
    { name: 'on death',      code: 'on death of player:\n    send "&cYou died! Respawning in 3 seconds..." to victim\n    broadcast "&e%victim% has died!"' },
    { name: 'command',       code: 'command /mycommand:\n    description: My custom command\n    permission: myserver.mycommand\n    trigger:\n        send "&aCommand executed!" to player' },
    { name: 'chest GUI',     code: 'command /menu:\n    trigger:\n        open chest gui with 3 rows named "&8&lServer Menu" to player\n        wait 1 tick\n        format slot 13 of player with emerald named "&aClick me!" with lore "&7Click to win!" to close' },
    { name: 'loop players',  code: 'loop all players:\n    send "&aHello, %loop-player%!" to loop-player' },
    { name: 'give item',     code: 'give player a diamond named "&bMagic Diamond" with lore "&7A very special item."' },
    { name: 'if/else',       code: 'if player has permission "myserver.vip":\n    send "&6You are a VIP!" to player\nelse:\n    send "&7You are not a VIP." to player' },
    { name: 'function',      code: 'function greet(p: player, msg: text):\n    send "&a%msg%" to {_p}' },
    { name: 'options',       code: 'options:\n    prefix: &8[&aMyServer&8]&r\n    version: 1.0.0\n\non join:\n    send "{@prefix} &aWelcome!" to player' },
    { name: 'set variable',  code: 'set {coins::%player%} to 0\nadd 100 to {coins::%player%}\nsend "&aYou have %{coins::%player%}% coins." to player' },
    { name: 'on break',      code: 'on break of diamond ore:\n    cancel event\n    send "&cYou cannot break diamond ore!" to player' },
    { name: 'on place',      code: 'on place of stone:\n    send "&7You placed a block." to player' },
    { name: 'teleport',      code: 'command /spawn:\n    trigger:\n        teleport player to spawn of world "world"\n        send "&aYou have been teleported to spawn!" to player' },
];

function _openSkSnippets(){
    var panel = $sk('mlp-sk-snippets-panel');
    var btn   = $sk('mlp-sk-snippets-btn');
    var list  = $sk('mlp-sk-snippets-list');
    if(!panel) return;
    if(list && !list.hasChildNodes()){
        SK_SNIPPETS.forEach(function(s){
            var b = document.createElement('button');
            b.className = 'mlp-sk-snippet-item'; b.type = 'button'; b.textContent = s.name;
            b.addEventListener('click', function(){ _insertSkSnippet(s.code); });
            list.appendChild(b);
        });
    }
    panel.classList.add('mlp-sk-snippets-open');
    if(btn) btn.classList.add('mlp-sk-btn-active');
}
function _closeSkSnippets(){
    var panel = $sk('mlp-sk-snippets-panel');
    var btn   = $sk('mlp-sk-snippets-btn');
    if(panel) panel.classList.remove('mlp-sk-snippets-open');
    if(btn)   btn.classList.remove('mlp-sk-btn-active');
}
function _insertSkSnippet(code){
    _closeSkSnippets();
    if(!skEditor) return;
    var sel = skEditor.getSelection();
    skEditor.executeEdits('snippet', [{ range: sel, text: code, forceMoveMarkers: true }]);
    skEditor.focus();
    _skUnsaved = true; setSkSave('● Unsaved');
}

/* ── Addon Panel ────────────────────────────────────────── */
var SK_ADDONS = [
    { name:'SkBee',           author:'Tlatoani',   desc:'Extra effects, conditions, and NBT support',       url:'https://github.com/ShaneBeee/SkBee' },
    { name:'SkQuery',         author:'Pikachu926', desc:'Extended Skript capabilities and effects',          url:'https://github.com/SkQuery/SkQuery' },
    { name:'Skellett',        author:'Govindas',   desc:'Bossbars, sidebars, and advanced effects',         url:'https://github.com/Govindas/Skellett' },
    { name:'skript-reflect',  author:'btk5h',      desc:'Java reflection — call any Java method',           url:'https://github.com/SkriptLang/skript-reflect' },
    { name:'Tuske',           author:'Sashie',     desc:'Advanced GUI and scoreboard support',               url:'https://github.com/Sashie/skDragon' },
    { name:'SkDragon',        author:'Rezz',       desc:'Particle effects and visual magic',                url:'https://github.com/Picono435/skDragon' },
    { name:'skript-yaml',     author:'Sashie',     desc:'Read and write YAML config files',                 url:'https://github.com/Sashie/skript-yaml' },
    { name:'SkriptMirror',    author:'btk5h',      desc:'Access entire Java API from Skript',               url:'https://github.com/SkriptLang/skript-reflect' },
    { name:'skript-db',       author:'tim740',     desc:'Connect Skript to MySQL/SQLite databases',         url:'https://github.com/tim740/skript-db' },
];

function _openSkAddons(){
    var panel = $sk('mlp-sk-addon-panel');
    var btn   = $sk('mlp-sk-addon-btn');
    if(panel) panel.classList.add('mlp-sk-addon-open');
    if(btn)   btn.classList.add('mlp-sk-btn-active');
    _renderAddonList();
    _skRenderMarketThemes();
    _skRenderMarketSyntax();
    _skRenderMarketApiList();
}
function _closeSkAddons(){
    var panel = $sk('mlp-sk-addon-panel');
    var btn   = $sk('mlp-sk-addon-btn');
    if(panel) panel.classList.remove('mlp-sk-addon-open');
    if(btn)   btn.classList.remove('mlp-sk-btn-active');
}
function _renderAddonList(){
    var list = $sk('mlp-sk-addon-list');
    if(!list) return;
    list.innerHTML = '';
    SK_ADDONS.forEach(function(addon){
        var item = document.createElement('div');
        item.className = 'mlp-sk-addon-item';
        var info = document.createElement('div');
        info.className = 'mlp-sk-addon-info';
        var nameEl = document.createElement('div');
        nameEl.className = 'mlp-sk-addon-name'; nameEl.textContent = addon.name;
        var authEl = document.createElement('div');
        authEl.className = 'mlp-sk-addon-author'; authEl.textContent = 'by ' + addon.author;
        var descEl = document.createElement('div');
        descEl.className = 'mlp-sk-addon-desc'; descEl.textContent = addon.desc;
        info.appendChild(nameEl); info.appendChild(authEl); info.appendChild(descEl);
        var btnEl = document.createElement('button');
        btnEl.className = 'mlp-sk-addon-btn' + (_skAddonState[addon.name] ? ' installed' : '');
        btnEl.type = 'button';
        btnEl.textContent = _skAddonState[addon.name] ? 'Remove' : 'Get';
        btnEl.addEventListener('click', function(){
            if(_skAddonState[addon.name]){
                delete _skAddonState[addon.name];
                skToast(addon.name + ' removed', 'succ', 1800);
            } else {
                _skAddonState[addon.name] = true;
                skToast(addon.name + ' — download from SpigotMC/GitHub', '', 3000);
                window.open(addon.url, '_blank');
            }
            _renderAddonList();
        });
        item.appendChild(info); item.appendChild(btnEl);
        list.appendChild(item);
    });
}

/* ── Settings, Themes, Syntax Packs, i18n & Addon API ─────────────────────
   Together these cover the remaining SkEditor-parity features: customizing
   the program in Settings, changing almost any UI color via a theme, a
   marketplace for themes/syntax-highlighting/addons, a documented addon API,
   and translating the program. Deliberately does NOT include any menu for
   publishing code to pastebin.com, skUnity Parser, or code.skript.pl. */

var MLP_SK_SETTINGS_LS = 'mlp_sk_settings';

var SK_THEMES = {
    dark:      { label:'Dark (Default)', bg:'#0e0e0e', surface:'#161616', border:'#2a2a2a', text:'#f0f0f0', muted:'#888',    monaco:'skript-dark'  },
    light:     { label:'Light',          bg:'#f4f4f5', surface:'#ffffff', border:'#dcdcdc', text:'#18181b', muted:'#71717a', monaco:'skript-light' },
    monokai:   { label:'Monokai',        bg:'#272822', surface:'#2d2e27', border:'#49483e', text:'#f8f8f2', muted:'#9a9986', monaco:'skript-dark'  },
    dracula:   { label:'Dracula',        bg:'#282a36', surface:'#2f3243', border:'#44475a', text:'#f8f8f2', muted:'#a9b1d6', monaco:'skript-dark'  },
    nord:      { label:'Nord',           bg:'#2e3440', surface:'#3b4252', border:'#4c566a', text:'#eceff4', muted:'#b3c2d6', monaco:'skript-dark'  },
    solarized: { label:'Solarized Dark', bg:'#002b36', surface:'#073642', border:'#0e4959', text:'#eee8d5', muted:'#93c9d1', monaco:'skript-dark'  },
    custom:    { label:'Custom' }
};

var SK_SYNTAX_PACKS = {
    classic: { label:'Classic',     desc:'The default balanced color scheme.', rules:[
        { token:'comment',         foreground:'6a9955', fontStyle:'italic' },
        { token:'string',          foreground:'ce9178' },
        { token:'variable.sk',     foreground:'4ec9b0', fontStyle:'bold' },
        { token:'regexp',          foreground:'d16969' },
        { token:'keyword',         foreground:'569cd6', fontStyle:'bold' },
        { token:'keyword.control', foreground:'c586c0' },
        { token:'type',            foreground:'4ec9b0' },
        { token:'constant',        foreground:'569cd6' },
        { token:'operators',       foreground:'9cdcfe' },
        { token:'number',          foreground:'b5cea8' }
    ]},
    vivid: { label:'Vivid', desc:'High-contrast neon colors.', rules:[
        { token:'comment',         foreground:'7fdb6a', fontStyle:'italic' },
        { token:'string',          foreground:'ffb86c' },
        { token:'variable.sk',     foreground:'50fa7b', fontStyle:'bold' },
        { token:'regexp',          foreground:'ff5555' },
        { token:'keyword',         foreground:'ff79c6', fontStyle:'bold' },
        { token:'keyword.control', foreground:'bd93f9' },
        { token:'type',            foreground:'8be9fd' },
        { token:'constant',        foreground:'ff79c6' },
        { token:'operators',       foreground:'f1fa8c' },
        { token:'number',          foreground:'bd93f9' }
    ]},
    pastel: { label:'Pastel', desc:'Softer, low-fatigue colors.', rules:[
        { token:'comment',         foreground:'8a9a8a', fontStyle:'italic' },
        { token:'string',          foreground:'d7b98e' },
        { token:'variable.sk',     foreground:'a3c9c7', fontStyle:'bold' },
        { token:'regexp',          foreground:'d19a9a' },
        { token:'keyword',         foreground:'9cb3d1', fontStyle:'bold' },
        { token:'keyword.control', foreground:'c3a6d1' },
        { token:'type',            foreground:'a3c9c7' },
        { token:'constant',        foreground:'9cb3d1' },
        { token:'operators',       foreground:'c9c9a3' },
        { token:'number',          foreground:'b8c9a3' }
    ]},
    mono: { label:'Monochrome', desc:'Mostly grayscale with a single accent.', rules:[
        { token:'comment',         foreground:'6e6e6e', fontStyle:'italic' },
        { token:'string',          foreground:'b5b5b5' },
        { token:'variable.sk',     foreground:'e5e5e5', fontStyle:'bold' },
        { token:'regexp',          foreground:'9a9a9a' },
        { token:'keyword',         foreground:'60a5fa', fontStyle:'bold' },
        { token:'keyword.control', foreground:'cfcfcf' },
        { token:'type',            foreground:'d4d4d4' },
        { token:'constant',        foreground:'60a5fa' },
        { token:'operators',       foreground:'a5a5a5' },
        { token:'number',          foreground:'c9c9c9' }
    ]}
};

var SK_SNIPPET_PACKS = {
    economy: { label:'Economy Starter Pack', desc:'Balance, pay, and shop snippets.', snippets:[
        { name:'give money',  code:'command /pay <player> <number>:\n    trigger:\n        remove arg-2 from {balance::%player%}\n        add arg-2 to {balance::%arg-1%}\n        send "&aSent %arg-2% coins to %arg-1%!" to player' },
        { name:'check balance', code:'command /balance:\n    trigger:\n        send "&aYour balance: &e%{balance::%player%}%" to player' }
    ]},
    combat: { label:'Combat Kit', desc:'Kill streaks and combat tags.', snippets:[
        { name:'kill streak', code:'on death:\n    add 1 to {killstreak::%attacker%}\n    set {killstreak::%victim%} to 0\n    broadcast "&c%attacker% &7is on a &e%{killstreak::%attacker%}% &7kill streak!"' }
    ]}
};

/* Default settings baseline — used on first run and by "Reset to Default". */
function _skDefaultSettings(){
    return {
        lang: 'en',
        theme: 'dark',
        syntax: 'classic',
        fontFamily: "'JetBrains Mono','Fira Code','Consolas',monospace",
        fontSize: 13,
        custom: { bg:'#0e0e0e', surface:'#161616', border:'#2a2a2a', text:'#f0f0f0' },
        installedAddons: []
    };
}
function _loadSkSettings(){
    if(_skSettings) return _skSettings;
    var d = _skDefaultSettings();
    try {
        var raw = JSON.parse(localStorage.getItem(MLP_SK_SETTINGS_LS));
        if(raw && typeof raw === 'object') d = Object.assign(d, raw, { custom: Object.assign(d.custom, raw.custom||{}) });
    } catch(e){}
    _skSettings = d;
    return d;
}
function _saveSkSettings(){
    try{ localStorage.setItem(MLP_SK_SETTINGS_LS, JSON.stringify(_skSettings)); }catch(e){}
}

/* ── i18n ──────────────────────────────────────────────────────────────── */
var SK_I18N = {
    en: { save:'Save', export:'Export', newfile:'New File', upload:'Upload', newdir:'New Dir', back:'Back', addons:'Marketplace', snippets:'Snippets', copy:'Copy', console:'Console', joinserver:'Host a test visual server', perms:'Permissions', leave:'Leave', clear:'Clear', settings:'Settings', guibuilder:'GUI Builder', ready:'Ready' },
    es: { save:'Guardar', export:'Exportar', newfile:'Nuevo Archivo', upload:'Subir', newdir:'Nueva Carpeta', back:'Atrás', addons:'Mercado', snippets:'Fragmentos', copy:'Copiar', console:'Consola', joinserver:'Host a test visual server', perms:'Permisos', leave:'Salir', clear:'Limpiar', settings:'Ajustes', guibuilder:'Editor de GUI', ready:'Listo' },
    de: { save:'Speichern', export:'Exportieren', newfile:'Neue Datei', upload:'Hochladen', newdir:'Neuer Ordner', back:'Zurück', addons:'Marktplatz', snippets:'Schnipsel', copy:'Kopieren', console:'Konsole', joinserver:'Host a test visual server', perms:'Berechtigungen', leave:'Verlassen', clear:'Leeren', settings:'Einstellungen', guibuilder:'GUI-Editor', ready:'Bereit' },
    fr: { save:'Enregistrer', export:'Exporter', newfile:'Nouveau Fichier', upload:'Importer', newdir:'Nouveau Dossier', back:'Retour', addons:'Marché', snippets:'Extraits', copy:'Copier', console:'Console', joinserver:'Host a test visual server', perms:'Permissions', leave:'Quitter', clear:'Effacer', settings:'Paramètres', guibuilder:'Éditeur GUI', ready:'Prêt' },
    pl: { save:'Zapisz', export:'Eksportuj', newfile:'Nowy Plik', upload:'Prześlij', newdir:'Nowy Folder', back:'Wstecz', addons:'Rynek', snippets:'Fragmenty', copy:'Kopiuj', console:'Konsola', joinserver:'Host a test visual server', perms:'Uprawnienia', leave:'Opuść', clear:'Wyczyść', settings:'Ustawienia', guibuilder:'Kreator GUI', ready:'Gotowy' },
    ru: { save:'Сохранить', export:'Экспорт', newfile:'Новый файл', upload:'Загрузить', newdir:'Новая папка', back:'Назад', addons:'Маркет', snippets:'Сниппеты', copy:'Копировать', console:'Консоль', joinserver:'Host a test visual server', perms:'Права', leave:'Выйти', clear:'Очистить', settings:'Настройки', guibuilder:'Редактор GUI', ready:'Готово' }
};
function _skApplyI18n(lang){
    var dict = SK_I18N[lang] || SK_I18N.en;
    var nodes = document.querySelectorAll('[data-i18n]');
    for(var i=0;i<nodes.length;i++){
        var key = nodes[i].getAttribute('data-i18n');
        if(dict[key]) nodes[i].textContent = dict[key];
    }
}

/* ── Theme application ────────────────────────────────────────────────── */
function _skThemeColors(key){
    if(key === 'custom') return _loadSkSettings().custom;
    return SK_THEMES[key] || SK_THEMES.dark;
}
function _skApplyTheme(key){
    var t = _skThemeColors(key);
    var root = document.documentElement;
    root.style.setProperty('--mlp-bg', t.bg);
    root.style.setProperty('--mlp-surface', t.surface);
    root.style.setProperty('--mlp-border', t.border);
    root.style.setProperty('--mlp-text', t.text);
    if(t.muted) root.style.setProperty('--mlp-text-muted', t.muted);
    _loadSkSettings().theme = key;
    if(window.monaco && skEditor){
        try{ window.monaco.editor.setTheme((key==='light') ? 'github-light' : 'github-dark'); }catch(e){}
    }
}
function _skApplySyntaxPack(key){
    var pack = SK_SYNTAX_PACKS[key] || SK_SYNTAX_PACKS.classic;
    if(window.monaco){
        try{
            window.monaco.editor.defineTheme('skript-dark',  { base:'vs-dark', inherit:true, rules:pack.rules, colors:{} });
            window.monaco.editor.defineTheme('skript-light', { base:'vs',      inherit:true, rules:pack.rules, colors:{} });
            var s = _loadSkSettings();
            window.monaco.editor.setTheme(s.theme === 'light' ? 'github-light' : 'github-dark');
        }catch(e){}
    }
    _loadSkSettings().syntax = key;
}
function _skApplyFont(){
    var s = _loadSkSettings();
    document.documentElement.style.setProperty('--mlp-font', s.fontFamily);
    if(skEditor){ try{ skEditor.updateOptions({ fontFamily: s.fontFamily, fontSize: s.fontSize }); }catch(e){} }
}
function _skApplyAllSettings(){
    var s = _loadSkSettings();
    _skApplyTheme(s.theme);
    _skApplySyntaxPack(s.syntax);
    _skApplyFont();
    _skApplyI18n(s.lang);
}

/* ── Settings modal ───────────────────────────────────────────────────── */
function _skOpenSettings(){
    var s = _loadSkSettings();
    var modal = $sk('mlp-sk-settings-modal');
    if(!modal) return;
    var langSel = $sk('mlp-sk-set-lang'); if(langSel) langSel.value = s.lang;
    var ffSel   = $sk('mlp-sk-set-font-family'); if(ffSel) ffSel.value = s.fontFamily;
    var fsInp   = $sk('mlp-sk-set-font-size'); if(fsInp) fsInp.value = s.fontSize;
    var cBg = $sk('mlp-sk-set-c-bg'), cSurf = $sk('mlp-sk-set-c-surface'), cBorder = $sk('mlp-sk-set-c-border'), cText = $sk('mlp-sk-set-c-text');
    if(cBg) cBg.value = s.custom.bg; if(cSurf) cSurf.value = s.custom.surface;
    if(cBorder) cBorder.value = s.custom.border; if(cText) cText.value = s.custom.text;
    _skRenderThemeSwatches($sk('mlp-sk-set-theme-swatches'), function(key){ _skApplyTheme(key); _skOpenSettings(); }, s.theme);
    modal.classList.add('mlp-sk-panel-open');
}
function _skCloseSettings(){
    var modal = $sk('mlp-sk-settings-modal');
    if(modal) modal.classList.remove('mlp-sk-panel-open');
    _saveSkSettings();
}
function _skRenderThemeSwatches(container, onPick, activeKey){
    if(!container) return;
    container.innerHTML = '';
    Object.keys(SK_THEMES).forEach(function(key){
        var t = _skThemeColors(key);
        var sw = document.createElement('div');
        sw.className = 'mlp-sk-theme-swatch' + (key===activeKey ? ' active' : '');
        sw.title = t.label;
        sw.innerHTML = '<span style="background:' + (t.bg||'#333') + '"></span><span style="background:' + (t.surface||'#444') + '"></span><small>' + _escHtml(t.label.split(' ')[0]) + '</small>';
        sw.addEventListener('click', function(){ onPick(key); });
        container.appendChild(sw);
    });
}
function _skWireSettingsControls(){
    function on(id, ev, fn){ var el = $sk(id); if(el && !el._skWired){ el.addEventListener(ev, fn); el._skWired = true; } }
    on('mlp-sk-set-lang', 'change', function(){ _skApplyI18n(this.value); _loadSkSettings().lang = this.value; _saveSkSettings(); });
    on('mlp-sk-set-font-family', 'change', function(){ _loadSkSettings().fontFamily = this.value; _skApplyFont(); _saveSkSettings(); });
    on('mlp-sk-set-font-size', 'change', function(){ var v = parseInt(this.value,10)||13; _loadSkSettings().fontSize = v; _skApplyFont(); _saveSkSettings(); });
    ['bg','surface','border','text'].forEach(function(k){
        on('mlp-sk-set-c-' + k, 'input', function(){
            var s = _loadSkSettings();
            s.custom[k] = this.value;
            s.theme = 'custom';
            _skApplyTheme('custom');
            _skRenderThemeSwatches($sk('mlp-sk-set-theme-swatches'), function(key){ _skApplyTheme(key); _skOpenSettings(); }, 'custom');
        });
    });
    on('mlp-sk-settings-reset', 'click', function(){
        if(!confirm('Reset all settings to default?')) return;
        _skSettings = _skDefaultSettings();
        _saveSkSettings();
        _skApplyAllSettings();
        _skOpenSettings();
        skToast('Settings reset', 'succ', 1800);
    });
    on('mlp-sk-settings-close', 'click', _skCloseSettings);
}

/* ── Marketplace: tabs, themes, syntax packs, addon API ──────────────────── */
function _skMarketSwitchTab(tab){
    document.querySelectorAll('.mlp-sk-market-tab').forEach(function(el){ el.classList.toggle('active', el.getAttribute('data-market-tab')===tab); });
    document.querySelectorAll('.mlp-sk-market-pane').forEach(function(el){ el.classList.remove('active'); });
    var pane = $sk('mlp-sk-market-' + tab);
    if(pane) pane.classList.add('active');
    if(tab==='themes') _skRenderMarketThemes();
    if(tab==='syntax') _skRenderMarketSyntax();
    if(tab==='plugins') _renderAddonList();
    if(tab==='api') _skRenderMarketApiList();
}
function _skRenderMarketThemes(){
    var list = $sk('mlp-sk-market-theme-list');
    if(!list) return;
    list.innerHTML = '';
    var s = _loadSkSettings();
    Object.keys(SK_THEMES).forEach(function(key){
        if(key==='custom') return;
        var t = SK_THEMES[key];
        var row = document.createElement('div');
        row.className = 'mlp-sk-theme-row';
        var sw = document.createElement('div'); sw.className = 'mlp-sk-theme-swatch';
        sw.innerHTML = '<span style="background:' + t.bg + '"></span><span style="background:' + t.surface + '"></span>';
        var info = document.createElement('div'); info.className = 'mlp-sk-theme-row-info';
        info.innerHTML = '<div class="mlp-sk-theme-row-name">' + _escHtml(t.label) + '</div><div class="mlp-sk-theme-row-desc">Full UI color theme</div>';
        var btn = document.createElement('button'); btn.className = 'mlp-sk-addon-btn' + (s.theme===key ? ' installed' : '');
        btn.type = 'button'; btn.textContent = s.theme===key ? 'Active' : 'Apply';
        btn.addEventListener('click', function(){ _skApplyTheme(key); _saveSkSettings(); skToast(t.label + ' theme applied', 'succ', 1800); _skRenderMarketThemes(); });
        row.appendChild(sw); row.appendChild(info); row.appendChild(btn);
        list.appendChild(row);
    });
}
function _skRenderMarketSyntax(){
    var list = $sk('mlp-sk-market-syntax-list');
    if(!list) return;
    list.innerHTML = '';
    var s = _loadSkSettings();
    Object.keys(SK_SYNTAX_PACKS).forEach(function(key){
        var p = SK_SYNTAX_PACKS[key];
        var row = document.createElement('div'); row.className = 'mlp-sk-syntax-row';
        var info = document.createElement('div'); info.className = 'mlp-sk-theme-row-info';
        info.innerHTML = '<div class="mlp-sk-theme-row-name">' + _escHtml(p.label) + '</div><div class="mlp-sk-theme-row-desc">' + _escHtml(p.desc) + '</div>';
        var btn = document.createElement('button'); btn.className = 'mlp-sk-addon-btn' + (s.syntax===key ? ' installed' : '');
        btn.type = 'button'; btn.textContent = s.syntax===key ? 'Active' : 'Apply';
        btn.addEventListener('click', function(){ _skApplySyntaxPack(key); _saveSkSettings(); skToast(p.label + ' syntax pack applied', 'succ', 1800); _skRenderMarketSyntax(); });
        row.appendChild(info); row.appendChild(btn);
        list.appendChild(row);
    });
}
function _skRenderMarketApiList(){
    var list = $sk('mlp-sk-market-api-list');
    if(!list) return;
    list.innerHTML = '';
    var s = _loadSkSettings();
    (s.installedAddons||[]).forEach(function(a){
        var row = document.createElement('div'); row.className = 'mlp-sk-theme-row';
        row.innerHTML = '<div class="mlp-sk-theme-row-info"><div class="mlp-sk-theme-row-name">' + _escHtml(a.name) + '</div><div class="mlp-sk-theme-row-desc">' + _escHtml(a.type) + ' addon</div></div>';
        list.appendChild(row);
    });
}

/* Documented, data-only addon API. Addons never contain executable code —
   only JSON describing a theme, syntax pack, or snippet pack — so installing
   one can never run arbitrary script. */
window.SkEditorAPI = {
    registerTheme: function(name, colors){
        var key = 'custom_' + name.toLowerCase().replace(/[^a-z0-9]+/g,'_');
        SK_THEMES[key] = { label:name, bg:colors.bg, surface:colors.surface, border:colors.border, text:colors.text, muted:colors.muted||'#888', monaco:'skript-dark' };
        return key;
    },
    registerSyntaxPack: function(name, rules){
        var key = 'custom_' + name.toLowerCase().replace(/[^a-z0-9]+/g,'_');
        SK_SYNTAX_PACKS[key] = { label:name, desc:'Custom addon syntax pack', rules:rules };
        return key;
    },
    registerSnippetPack: function(name, snippets){
        snippets.forEach(function(s){ SK_SNIPPETS.push(s); });
        return name;
    },
    listThemes: function(){ return Object.keys(SK_THEMES); },
    listSyntaxPacks: function(){ return Object.keys(SK_SYNTAX_PACKS); }
};

function _skInstallAddonManifest(json){
    var manifest;
    try { manifest = JSON.parse(json); } catch(e){ skToast('Invalid addon JSON', 'err', 2200); return; }
    if(!manifest || typeof manifest !== 'object' || !manifest.type || !manifest.name){
        skToast('Addon manifest must include "type" and "name"', 'err', 2400); return;
    }
    var s = _loadSkSettings();
    if(manifest.type === 'theme'){
        var key = window.SkEditorAPI.registerTheme(manifest.name, manifest);
        _skApplyTheme(key); s.theme = key;
    } else if(manifest.type === 'syntax'){
        var skey = window.SkEditorAPI.registerSyntaxPack(manifest.name, manifest.rules || SK_SYNTAX_PACKS.classic.rules);
        _skApplySyntaxPack(skey); s.syntax = skey;
    } else if(manifest.type === 'snippets'){
        window.SkEditorAPI.registerSnippetPack(manifest.name, manifest.snippets || []);
    } else {
        skToast('Unknown addon type "' + manifest.type + '"', 'err', 2400); return;
    }
    s.installedAddons = s.installedAddons || [];
    s.installedAddons.push({ name:manifest.name, type:manifest.type });
    _saveSkSettings();
    _skRenderMarketApiList();
    skToast('Installed "' + manifest.name + '"', 'succ', 2200);
}

/* ── Visual GUI Builder ───────────────────────────────────────────────── */
function _skOpenGuiBuilder(){
    var modal = $sk('mlp-sk-guibuilder-modal');
    if(!modal) return;
    var sizeSel = $sk('mlp-sk-gb-size');
    _skGbSize = sizeSel ? parseInt(sizeSel.value,10) : 27;
    _skGbSlots = {};
    _skGbActiveSlot = null;
    var dl = $sk('mlp-sk-gb-item-list');
    if(dl && !dl.hasChildNodes()){
        SK_KNOWN_ITEMS.slice(0, 200).forEach(function(it){ var o=document.createElement('option'); o.value=it; dl.appendChild(o); });
    }
    _skRenderGbGrid();
    modal.classList.add('mlp-sk-panel-open');
}
function _skCloseGuiBuilder(){
    var modal = $sk('mlp-sk-guibuilder-modal');
    if(modal) modal.classList.remove('mlp-sk-panel-open');
    var er = $sk('mlp-sk-gb-editrow');
    if(er) er.classList.remove('open');
}
function _skRenderGbGrid(){
    var grid = $sk('mlp-sk-gb-grid');
    if(!grid) return;
    grid.style.gridTemplateColumns = 'repeat(9,32px)';
    grid.innerHTML = '';
    for(var i=0;i<_skGbSize;i++){
        (function(idx){
            var slot = document.createElement('div');
            slot.className = 'mlp-sk-gb-slot' + (_skGbSlots[idx] ? ' filled' : '');
            if(_skGbSlots[idx]) slot.innerHTML = _skItemImgTag(_skGbSlots[idx].item);
            slot.addEventListener('click', function(){ _skGbEditSlot(idx); });
            grid.appendChild(slot);
        })(i);
    }
}
function _skGbEditSlot(idx){
    _skGbActiveSlot = idx;
    var er = $sk('mlp-sk-gb-editrow');
    if(er) er.classList.add('open');
    var existing = _skGbSlots[idx];
    var itemInp = $sk('mlp-sk-gb-item'), nameInp = $sk('mlp-sk-gb-name'), loreInp = $sk('mlp-sk-gb-lore');
    if(itemInp) itemInp.value = existing ? existing.item : '';
    if(nameInp) nameInp.value = existing ? existing.name : '';
    if(loreInp) loreInp.value = existing ? existing.lore : '';
    if(itemInp) itemInp.focus();
}
function _skGbApplySlot(){
    if(_skGbActiveSlot === null) return;
    var itemInp = $sk('mlp-sk-gb-item'), nameInp = $sk('mlp-sk-gb-name'), loreInp = $sk('mlp-sk-gb-lore');
    var item = (itemInp && itemInp.value.trim()) || '';
    if(!item){ skToast('Enter an item name', 'err', 1800); return; }
    _skGbSlots[_skGbActiveSlot] = { item: item.toLowerCase().replace(/\s+/g,'_'), name: (nameInp&&nameInp.value)||'', lore: (loreInp&&loreInp.value)||'' };
    _skRenderGbGrid();
    skToast('Slot ' + _skGbActiveSlot + ' set', 'succ', 1400);
}
function _skGbClearSlot(){
    if(_skGbActiveSlot === null) return;
    delete _skGbSlots[_skGbActiveSlot];
    _skRenderGbGrid();
    var er = $sk('mlp-sk-gb-editrow');
    if(er) er.classList.remove('open');
    _skGbActiveSlot = null;
}
function _skGbGenerateCode(){
    var titleInp = $sk('mlp-sk-gb-title');
    var title = (titleInp && titleInp.value) || 'Menu';
    var rows = Math.max(1, Math.round(_skGbSize / 9));
    var lines = [];
    lines.push('open chest gui with ' + rows + ' rows named "' + title + '" to player');
    lines.push('wait 1 tick');
    Object.keys(_skGbSlots).sort(function(a,b){ return a-b; }).forEach(function(k){
        var s = _skGbSlots[k];
        var line = 'format slot ' + k + ' of player with ' + s.item;
        if(s.name) line += ' named "' + s.name + '"';
        if(s.lore) line += ' with lore "' + s.lore + '"';
        line += ' to close';
        lines.push(line);
    });
    return lines.join('\n');
}
function _skGbInsertCode(){
    var code = _skGbGenerateCode();
    _skCloseGuiBuilder();
    if(!skEditor) return;
    var sel = skEditor.getSelection();
    skEditor.executeEdits('gui-builder', [{ range: sel, text: code, forceMoveMarkers: true }]);
    skEditor.focus();
    _skUnsaved = true; setSkSave('● Unsaved');
    skToast('GUI code inserted', 'succ', 1800);
}

/* Removes a trailing "# comment" while ignoring '#' characters inside quoted strings
   (so &#RRGGBB hex color codes inside "..." literals survive stripping). */
function _skStripComment(line){
    var inStr = false;
    for(var i = 0; i < line.length; i++){
        var ch = line.charAt(i);
        if(ch === '"') inStr = !inStr;
        else if(ch === '#' && !inStr) return line.slice(0, i);
    }
    return line;
}

/* ── AI Chat ────────────────────────────────────────────── */
function _skGetChatKey(pid){ return 'mlp_sk_chat_' + (pid||'default'); }
function _skGetChatHistory(key){
    if(!_skChatHistories[key]){ try{ _skChatHistories[key]=JSON.parse(localStorage.getItem(key))||[]; }catch(e){ _skChatHistories[key]=[]; } }
    return _skChatHistories[key];
}
function _skSaveChatHistory(key, h){ _skChatHistories[key]=h; try{ localStorage.setItem(key,JSON.stringify(h)); }catch(e){} }

function _openSkChat(){
    var s=$sk('mlp-sk-chat-sidebar'), o=$sk('mlp-sk-chat-overlay');
    if(s) s.classList.add('mlp-sk-chat-open');
    if(o) o.classList.add('mlp-sk-chat-open');
    var inp=$sk('mlp-sk-chat-input');
    if(inp) setTimeout(function(){ inp.focus(); }, 100);
}
function _closeSkChat(){
    var s=$sk('mlp-sk-chat-sidebar'), o=$sk('mlp-sk-chat-overlay');
    if(s) s.classList.remove('mlp-sk-chat-open');
    if(o) o.classList.remove('mlp-sk-chat-open');
}
function _skOpenMobileSidebar(){
    var sb=$sk('mlp-sk-sidebar'), ovl=$sk('mlp-sk-sidebar-mob-overlay');
    if(sb)  sb.classList.add('mlp-sk-sidebar-open');
    if(ovl) ovl.classList.add('mlp-sk-sidebar-open');
    document.body.style.overflow='hidden';
}
function _skCloseMobileSidebar(){
    var sb=$sk('mlp-sk-sidebar'), ovl=$sk('mlp-sk-sidebar-mob-overlay');
    if(sb)  sb.classList.remove('mlp-sk-sidebar-open');
    if(ovl) ovl.classList.remove('mlp-sk-sidebar-open');
    document.body.style.overflow='';
}

function _showSkThinking(){
    var msgs = $sk('mlp-sk-chat-messages');
    if(!msgs || _skThinkingEl) return;
    var b = document.createElement('div');
    b.className = 'mlp-sk-thinking-bubble';
    b.innerHTML = '<svg width="28" height="28" viewBox="0 0 28 28" fill="none"><circle class="mlp-sk-arc-track" cx="14" cy="14" r="10" stroke="#4ade80" stroke-width="2.5"/><path class="mlp-sk-arc-spinner" d="M14 4 A10 10 0 0 1 24 14" stroke="#4ade80" stroke-width="2.5"/></svg><span class="mlp-sk-thinking-label">Thinking…</span>';
    msgs.appendChild(b);
    msgs.scrollTop = msgs.scrollHeight;
    _skThinkingEl = b;
}
function _hideSkThinking(){
    if(_skThinkingEl && _skThinkingEl.parentNode){ _skThinkingEl.parentNode.removeChild(_skThinkingEl); }
    _skThinkingEl = null;
}

function _renderSkMdInline(text){
    var frag = document.createDocumentFragment();
    var re = /(`[^`]+`|\*\*[\s\S]+?\*\*|\*[^*\n]+?\*)/g;
    var last=0, m;
    while((m=re.exec(text))!==null){
        if(m.index>last) frag.appendChild(document.createTextNode(text.slice(last,m.index)));
        var tok=m[0];
        if(tok.startsWith('**')){ var s=document.createElement('strong'); s.textContent=tok.slice(2,-2); frag.appendChild(s); }
        else if(tok.startsWith('`')){ var c=document.createElement('code'); c.className='mlp-sk-md-code'; c.textContent=tok.slice(1,-1); frag.appendChild(c); }
        else { var em=document.createElement('em'); em.textContent=tok.slice(1,-1); frag.appendChild(em); }
        last=m.index+tok.length;
    }
    if(last<text.length) frag.appendChild(document.createTextNode(text.slice(last)));
    return frag;
}

function _buildSkCodeBlock(lang, code){
    var wrap = document.createElement('div');
    wrap.className = 'mlp-sk-chat-code-wrap';
    var hdr = document.createElement('div');
    hdr.className = 'mlp-sk-chat-code-header';
    var langEl = document.createElement('span');
    langEl.className = 'mlp-sk-chat-code-lang';
    langEl.textContent = lang || 'skript';
    var acts = document.createElement('div');
    acts.className = 'mlp-sk-chat-code-actions';
    var copyBtn = document.createElement('button');
    copyBtn.className = 'mlp-sk-chat-code-copy'; copyBtn.type='button'; copyBtn.textContent='Copy';
    copyBtn.addEventListener('click', function(){ navigator.clipboard&&navigator.clipboard.writeText(code).then(function(){ copyBtn.textContent='✓ Copied'; setTimeout(function(){ copyBtn.textContent='Copy'; },1800); }); });
    var applyBtn = document.createElement('button');
    applyBtn.className = 'mlp-sk-chat-code-apply'; applyBtn.type='button'; applyBtn.textContent='▶ Apply';
    applyBtn.addEventListener('click', function(){ _skApplyCode(code, applyBtn); });
    acts.appendChild(applyBtn); acts.appendChild(copyBtn);
    hdr.appendChild(langEl); hdr.appendChild(acts);
    var pre = document.createElement('pre');
    pre.className = 'mlp-sk-chat-code-pre'; pre.textContent = code;
    wrap.appendChild(hdr); wrap.appendChild(pre);
    return wrap;
}

function _skApplyCode(code, btn){
    if(!skEditor) return;
    _skUndoStack.push(skEditor.getValue());
    skEditor.setValue(code);
    skEditor.setScrollPosition({ scrollTop:0 });
    _skUnsaved=true; setSkSave('● Unsaved');
    if(btn){ btn.textContent='✓ Applied'; btn.classList.add('mlp-sk-applied'); }
    if(btn && btn.parentNode && !btn.parentNode.querySelector('.mlp-sk-chat-undo-btn')){
        var ub = document.createElement('button');
        ub.className='mlp-sk-chat-undo-btn'; ub.type='button'; ub.innerHTML='↩ Undo';
        ub.addEventListener('click', function(){
            var prev=_skUndoStack.pop();
            if(prev!==undefined){ skEditor.setValue(prev); skEditor.setScrollPosition({scrollTop:0}); _skUnsaved=true; setSkSave('● Unsaved'); }
            if(btn){ btn.textContent='▶ Apply'; btn.classList.remove('mlp-sk-applied'); }
            ub.parentNode&&ub.parentNode.removeChild(ub);
        });
        btn.parentNode.appendChild(ub);
    }
}

function _appendSkChatMsg(role, text){
    var msgs = $sk('mlp-sk-chat-messages');
    if(!msgs) return;
    var empty = msgs.querySelector('.mlp-sk-chat-empty');
    if(empty) msgs.innerHTML = '';
    var bubble = document.createElement('div');
    bubble.className = 'mlp-sk-chat-msg ' + role;
    if(role === 'assistant'){
        var parts = text.split(/(```[\w]*\n[\s\S]*?```)/g);
        parts.forEach(function(part){
            var fenced = part.match(/^```([\w]*)\n([\s\S]*?)```$/);
            if(fenced){
                bubble.appendChild(_buildSkCodeBlock(fenced[1]||'skript', fenced[2].replace(/\n$/,'')));
            } else if(part.trim()){
                var lines = part.split('\n');
                lines.forEach(function(line, i){
                    if(/^### /.test(line)){ var h=document.createElement('span'); h.className='mlp-sk-md-h3'; h.appendChild(_renderSkMdInline(line.slice(4))); bubble.appendChild(h); }
                    else if(/^## /.test(line)){ var h=document.createElement('span'); h.className='mlp-sk-md-h2'; h.appendChild(_renderSkMdInline(line.slice(3))); bubble.appendChild(h); }
                    else if(line){ var sp=document.createElement('span'); sp.appendChild(_renderSkMdInline(line)); bubble.appendChild(sp); }
                    if(i<lines.length-1) bubble.appendChild(document.createElement('br'));
                });
            }
        });
    } else {
        bubble.textContent = text;
    }
    msgs.appendChild(bubble);
    msgs.scrollTop = msgs.scrollHeight;
}

function _sendSkChat(){
    if(_skChatBusy) return;
    var input = $sk('mlp-sk-chat-input');
    var text  = _skTsPending || (input && input.value.trim());
    if(!text) return;
    _skTsPending = '';
    if(input) input.value = '';

    if(!_skTsVerified){
        _skTsPending = text;
        _appendSkChatMsg('user', text);
        _appendSkChatMsg('assistant', 'Please complete the verification to continue.');
        _renderSkTurnstile();
        return;
    }

    var chatKey = _skGetChatKey(_skActiveId);
    var history = _skGetChatHistory(chatKey);
    history.push({ role:'user', content:text });
    _skSaveChatHistory(chatKey, history);
    _appendSkChatMsg('user', text);
    _skChatBusy = true;
    _showSkThinking();

    var skCode = (skEditor && skEditor.getValue) ? skEditor.getValue() : '';
    var fd = new FormData();
    fd.append('action',          'mlp_ai_chat_skript');
    fd.append('nonce',           MLP_SK_NONCE);
    fd.append('message',         text);
    fd.append('skript_code',     skCode);
    fd.append('turnstile_token', _skTsToken);
    fd.append('history',         JSON.stringify(history.slice(-12,-1)));

    _skChatAbort = new AbortController();
    fetch(MLP_SK_AJAX_URL, { method:'POST', body:fd, signal:_skChatAbort.signal })
        .then(function(r){ return r.json(); })
        .then(function(data){
            _hideSkThinking();
            var h = _skGetChatHistory(chatKey);
            if(data.success && data.data && data.data.reply){
                var reply = data.data.reply;
                h.push({ role:'assistant', content:reply });
                _skSaveChatHistory(chatKey, h);
                _appendSkChatMsg('assistant', reply);
            } else {
                var err = (data.data && data.data.message) ? data.data.message : 'AI unavailable. Try again later.';
                _appendSkChatMsg('assistant', '⚠ ' + err);
            }
        })
        .catch(function(err){
            _hideSkThinking();
            if(err.name !== 'AbortError') _appendSkChatMsg('assistant', '⚠ Network error: ' + err.message);
        })
        .finally(function(){ _skChatBusy=false; _hideSkThinking(); _removeSkTurnstileWidget(); });
}

function _removeSkTurnstileWidget(){
    if(_skTsWidgetId!==null && window.turnstile){ try{ window.turnstile.remove(_skTsWidgetId); }catch(e){} _skTsWidgetId=null; }
    if(_skTsWidgetEl && _skTsWidgetEl.parentNode) _skTsWidgetEl.parentNode.removeChild(_skTsWidgetEl);
    _skTsWidgetEl=null;
}

function _renderSkTurnstile(){
    if(!MLP_SK_TS_KEY) return;
    _removeSkTurnstileWidget();
    var msgs = $sk('mlp-sk-chat-messages');
    if(!msgs) return;
    var container = document.createElement('div');
    container.style.cssText='padding:6px 0;display:flex;justify-content:center;';
    var widgetDiv = document.createElement('div');
    container.appendChild(widgetDiv);
    msgs.appendChild(container);
    msgs.scrollTop = msgs.scrollHeight;
    _skTsWidgetEl = container;
    function doRender(){
        if(!window.turnstile||!window.turnstile.render) return;
        _skTsWidgetId = window.turnstile.render(widgetDiv,{
            sitekey:MLP_SK_TS_KEY, theme:'dark',
            callback:function(token){ _skTsToken=token; _skTsVerified=true; setTimeout(function(){ _sendSkChat(); },300); },
            'error-callback':function(){ _skTsVerified=false; _skTsToken=''; }
        });
    }
    if(window.turnstile&&window.turnstile.render){ doRender(); }
    else {
        var s=document.createElement('script'); s.src='https://challenges.cloudflare.com/turnstile/v0/api.js?render=explicit'; s.async=true; s.onload=doRender; document.head.appendChild(s);
    }
}

/* ── File manager ───────────────────────────────────────── */
var SK_DEFAULT_FILES = {
    'code.sk': '# code.sk — Skript 2.9\n# SkriptEdit · Minecraft Skript IDE\n\noptions:\n    prefix: &8[&aMyServer&8]&r\n\non join:\n    send "{@prefix} &aWelcome, %player%!" to player\n    if player has played before:\n        send "{@prefix} &7You last played on %{lastlogin::%player%}%." to player\n    else:\n        set {lastlogin::%player%} to now\n        broadcast "&e%player% &7joined for the first time!"\n\ncommand /heal [<player=%player%>]:\n    description: Heal a player\n    permission: myserver.heal\n    trigger:\n        heal arg-1\n        send "{@prefix} &aYou have been healed!" to arg-1\n        if arg-1 is not player:\n            send "{@prefix} &aYou healed %arg-1%." to player\n\ncommand /menu:\n    description: Open the server menu\n    trigger:\n        open chest gui with 3 rows named "&8&lServer Menu" to player\n        wait 1 tick\n        format slot 11 of player with emerald named "&aInfo" with lore "&7View server information" to close\n        format slot 13 of player with compass named "&bNavigate" with lore "&7Explore the world" to nothing\n        format slot 15 of player with book named "&eRules" with lore "&7Read the server rules" to close\n',
};

function _skInitFiles(p){
    /* Guard: arrays look like objects but produce numeric keys ('0','1'…), so reject them */
    if(p.files && typeof p.files==='object' && !Array.isArray(p.files) && Object.keys(p.files).length > 0){
        _skFiles = JSON.parse(JSON.stringify(p.files));
    } else {
        _skFiles = JSON.parse(JSON.stringify(SK_DEFAULT_FILES));
        if(p.skript) _skFiles['code.sk'] = p.skript;
    }
    var keys = Object.keys(_skFiles);
    _skActiveFile = (p.activeFile && _skFiles.hasOwnProperty(p.activeFile)) ? p.activeFile : (keys[0]||'code.sk');
    _skFileOrder  = (Array.isArray(p.fileOrder) && p.fileOrder.length)
        ? p.fileOrder.filter(function(f){ return _skFiles.hasOwnProperty(f); })
        : keys.slice();
    _skRenderSidebarFiles();
}

function _skSwitchFile(fname){
    if(!_skFiles.hasOwnProperty(fname)) return;
    if(skEditor && _skActiveFile) _skFiles[_skActiveFile] = skEditor.getValue();
    _skActiveFile = fname;
    if(skEditor){
        skEditor.setValue(_skFiles[fname]||'');
        skEditor.setScrollPosition({ scrollTop:0 });
        var ext = fname.split('.').pop().toLowerCase();
        var langMap = { sk:'skript', yml:'yaml', yaml:'yaml', txt:'plaintext', json:'json', md:'markdown' };
        var model = skEditor.getModel();
        if(model && window.monaco) window.monaco.editor.setModelLanguage(model, langMap[ext]||'plaintext');
    }
    if(_skActiveId) updateProject(_skActiveId, { activeFile:fname, skript:_skFiles[fname]||'' });
    _skRenderSidebarFiles();
    _skUnsaved=false; setSkSave('');
}

function _skFileIcon(fname){
    var ext = fname.split('.').pop().toLowerCase();
    var cols = { sk:'#22c55e', yml:'#f59e0b', yaml:'#f59e0b', txt:'#9ca3af', json:'#f59e0b', md:'#34d399' };
    var col = cols[ext]||'#6b7280';
    return '<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="' + col + '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>';
}

function _skRenderSidebarFiles(){
    var list = $sk('mlp-sk-file-list');
    if(!list) return;
    list.innerHTML = '';
    Object.keys(_skFiles).forEach(function(f){ if(_skFileOrder.indexOf(f)===-1) _skFileOrder.push(f); });
    _skFileOrder = _skFileOrder.filter(function(f){ return _skFiles.hasOwnProperty(f); });

    var rootFiles = [];
    var dirMap    = {};
    var dirOrder  = [];
    _skFileOrder.forEach(function(fname){
        var slash = fname.indexOf('/');
        if(slash === -1){
            rootFiles.push(fname);
        } else {
            var dir = fname.substring(0, slash);
            if(!dirMap[dir]){ dirMap[dir] = []; dirOrder.push(dir); }
            dirMap[dir].push(fname);
        }
    });

    rootFiles.forEach(function(fname){ _skRenderFileRow(list, fname, false); });

    dirOrder.forEach(function(dir){
        var dirEl = document.createElement('div');
        dirEl.className = 'mlp-sk-sidebar-dir';
        dirEl.dataset.dir = dir;
        dirEl.innerHTML = '<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>' + _escHtml(dir) + '/';
        dirEl.addEventListener('dragover', function(e){
            if(!_skDragFile) return;
            e.preventDefault();
            e.dataTransfer.dropEffect = 'move';
            dirEl.classList.add('mlp-sk-dir-drop-target');
        });
        dirEl.addEventListener('dragleave', function(){ dirEl.classList.remove('mlp-sk-dir-drop-target'); });
        dirEl.addEventListener('drop', function(e){
            e.preventDefault();
            dirEl.classList.remove('mlp-sk-dir-drop-target');
            if(_skDragFile) _skMoveToDir(_skDragFile, dir);
        });
        list.appendChild(dirEl);
        dirMap[dir].forEach(function(fname){ _skRenderFileRow(list, fname, true); });
    });
}

function _skRenderFileRow(list, fname, indented){
    var isActive    = fname === _skActiveFile;
    var displayName = fname.indexOf('/') !== -1 ? fname.split('/').pop() : fname;

    var row = document.createElement('div');
    row.className = 'mlp-sk-file-row' + (isActive ? ' mlp-sk-sidebar-active' : '');
    row.draggable = true;

    var fileBtn = document.createElement('button');
    fileBtn.className = 'mlp-sk-sidebar-file';
    fileBtn.type = 'button';
    if(indented) fileBtn.style.paddingLeft = '24px';
    fileBtn.innerHTML = _skFileIcon(fname) + ' ' + _escHtml(displayName);
    fileBtn.title = fname;
    fileBtn.addEventListener('click', function(){ _skSwitchFile(fname); });

    var acts = document.createElement('div');
    acts.className = 'mlp-sk-file-actions';

    var renBtn = document.createElement('button');
    renBtn.className = 'mlp-sk-file-act-btn'; renBtn.type='button'; renBtn.title='Rename';
    renBtn.innerHTML = '<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>';
    renBtn.addEventListener('click', function(e){ e.stopPropagation(); _skRenameFile(fname); });

    var delBtn = document.createElement('button');
    delBtn.className = 'mlp-sk-file-act-btn mlp-sk-file-del-btn'; delBtn.type='button'; delBtn.title='Delete';
    delBtn.innerHTML = '<svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>';
    delBtn.addEventListener('click', function(e){ e.stopPropagation(); _skDeleteFile(fname); });

    acts.appendChild(renBtn); acts.appendChild(delBtn);
    row.appendChild(fileBtn); row.appendChild(acts);

    /* Drag/drop */
    row.addEventListener('dragstart', function(e){ _skDragFile=fname; e.dataTransfer.effectAllowed='move'; e.dataTransfer.setData('text/plain', fname); row.classList.add('mlp-sk-drag-source'); });
    row.addEventListener('dragend', function(){ _skDragFile=null; row.classList.remove('mlp-sk-drag-source'); _skRenderSidebarFiles(); });
    row.addEventListener('dragover', function(e){ if(!_skDragFile||_skDragFile===fname) return; e.preventDefault(); var rect=row.getBoundingClientRect(); _skDragPos=e.clientY<rect.top+rect.height/2?'above':'below'; _skDragOver=fname; row.classList.toggle('mlp-sk-drop-above',_skDragPos==='above'); row.classList.toggle('mlp-sk-drop-below',_skDragPos==='below'); });
    row.addEventListener('dragleave', function(){ row.classList.remove('mlp-sk-drop-above','mlp-sk-drop-below'); });
    row.addEventListener('drop', function(e){ e.preventDefault(); if(!_skDragFile||_skDragFile===fname) return; var fromIdx=_skFileOrder.indexOf(_skDragFile), toIdx=_skFileOrder.indexOf(fname); _skFileOrder.splice(fromIdx,1); _skFileOrder.splice(_skDragPos==='above'?toIdx:toIdx+1,0,_skDragFile); _skRenderSidebarFiles(); });

    list.appendChild(row);
}

function _skNewFile(dirPrefix){
    var defName = dirPrefix ? dirPrefix + '/untitled.sk' : undefined;
    var name = prompt('New file name (e.g. shop.sk):', defName);
    if(!name) return;
    name = name.trim().replace(/\\/g, '/').replace(/^\/+|\/+$/g, '');
    if(!name) return;
    if(!/\.\w+$/.test(name)) name += '.sk';
    if(_skFiles.hasOwnProperty(name)){ skToast('File already exists', 'err', 2000); return; }
    _skFiles[name] = '# ' + name + '\n';
    _skFileOrder.push(name);
    _skSwitchFile(name);
    _skUnsaved=true; setSkSave('● Unsaved');
}

function _skNewDirectory(){
    var dir = prompt('New directory name:');
    if(!dir) return;
    dir = dir.trim().replace(/\\/g, '/').replace(/^\/+|\/+$/g, '').replace(/\/+/g, '/');
    if(!dir) return;
    var fname = dir + '/main.sk';
    if(_skFiles.hasOwnProperty(fname)){ skToast('Directory already exists', 'err', 2000); return; }
    _skFiles[fname] = '# ' + fname + '\n';
    if(_skFileOrder.indexOf(fname) === -1) _skFileOrder.push(fname);
    _skRenderSidebarFiles();
    _skSwitchFile(fname);
    _skUnsaved=true; setSkSave('● Unsaved');
    skToast('Created ' + dir + '/', 'succ', 1800);
}

function _skMoveToDir(fname, dir){
    var base    = fname.indexOf('/') !== -1 ? fname.split('/').pop() : fname;
    var newName = dir + '/' + base;
    if(newName === fname) return;
    if(_skFiles.hasOwnProperty(newName)){ skToast('"' + base + '" already exists in ' + dir + '/', 'err', 2000); return; }
    _skFiles[newName] = _skFiles[fname];
    delete _skFiles[fname];
    if(_skActiveFile === fname) _skActiveFile = newName;
    var idx = _skFileOrder.indexOf(fname);
    if(idx !== -1) _skFileOrder[idx] = newName; else _skFileOrder.push(newName);
    _skUnsaved=true; setSkSave('● Unsaved');
    _skRenderSidebarFiles();
    skToast('Moved ' + base + ' → ' + dir + '/', 'succ', 1800);
}

function _skRenameFile(oldName){
    var newName = prompt('Rename file:', oldName);
    if(!newName||newName===oldName) return;
    newName = newName.trim().replace(/\\/g, '/').replace(/^\/+|\/+$/g, '');
    if(!newName) return;
    if(!/\.\w+$/.test(newName)) newName += '.sk';
    if(_skFiles.hasOwnProperty(newName)){ skToast('File already exists', 'err', 2000); return; }
    _skFiles[newName] = _skFiles[oldName];
    delete _skFiles[oldName];
    var idx = _skFileOrder.indexOf(oldName);
    if(idx!==-1) _skFileOrder[idx] = newName;
    if(_skActiveFile===oldName) _skActiveFile = newName;
    _skUnsaved=true; setSkSave('● Unsaved');
    _skRenderSidebarFiles();
    skToast('Renamed to ' + newName, 'succ', 1800);
}

function _skDeleteFile(fname){
    if(Object.keys(_skFiles).length <= 1){ skToast('Cannot delete the last file', 'err', 2000); return; }
    if(!confirm('Delete ' + fname + '?')) return;
    delete _skFiles[fname];
    _skFileOrder = _skFileOrder.filter(function(f){ return f!==fname; });
    _skUnsaved=true; setSkSave('● Unsaved');
    if(_skActiveFile===fname) _skSwitchFile(_skFileOrder[0]||'main.sk');
    else _skRenderSidebarFiles();
    skToast(fname + ' deleted', '', 1800);
}

/* ── Monaco registration ─────────────────────────────────── */
function _registerSkLanguage(){
    if(!window.monaco || window._mlpSkLangRegistered) return;
    window._mlpSkLangRegistered = true;

    window.monaco.languages.register({ id:'skript' });

    window.monaco.languages.setMonarchTokensProvider('skript', {
        defaultToken: '',
        ignoreCase: true,
        tokenizer: {
            root: [
                [/#.*$/, 'comment'],
                [/"[^"]*"/, 'string'],
                [/'[^']*'/, 'string'],
                [/\{[^}]*\}/, 'variable.sk'],
                [/&[0-9a-fklmnorA-FKLMNOR]/i, 'regexp'],
                [/\b(on|if|else if|else|loop|while|wait|stop|cancel event|return|trigger|command|options|function|import|do)\b/, 'keyword'],
                [/\b(set|add|remove|delete|give|take|send|broadcast|teleport|kill|damage|heal|spawn|drop|apply|execute|make|clear|run|open|close|play|push|pull|show|hide|enable|disable|fire|log|assert|check|format)\b/, 'keyword.control'],
                [/\b(player|entity|item|block|world|location|number|integer|text|boolean|list|map|chunk|biome|vector|direction|color|material|slot|event|console)\b/, 'type'],
                [/\b(true|false|null|none|all|every|any|no|random|last|first)\b/, 'constant'],
                [/\b(is|is not|contains|and|or|not|from|to|by|of|at|in|greater than|less than|equal to)\b/, 'operators'],
                [/\b\d+(\.\d+)?\b/, 'number'],
            ]
        }
    });

    /* ── GitHub-style Monaco themes ─────────────────────────────────────────────
       Token rules mirror github.com's VS Code theme (github-vscode-theme).
       Syntax-pack rules from the marketplace are merged on top so the user's
       chosen colour pack still applies; the GitHub chrome (bg, gutter, cursor…)
       always stays intact.                                                       */

    /* GitHub Dark (default) */
    window.monaco.editor.defineTheme('github-dark', {
        base: 'vs-dark', inherit: false,
        rules: [
            { token: '',                foreground: 'c9d1d9'                    }, /* default text      */
            { token: 'comment',         foreground: '8b949e', fontStyle:'italic'},
            { token: 'string',          foreground: 'a5d6ff'                    },
            { token: 'number',          foreground: '79c0ff'                    },
            { token: 'keyword',         foreground: 'ff7b72', fontStyle:'bold'  },
            { token: 'keyword.control', foreground: 'ff7b72'                    },
            { token: 'type',            foreground: 'ffa657'                    },
            { token: 'constant',        foreground: '79c0ff'                    },
            { token: 'operators',       foreground: 'ff7b72'                    },
            { token: 'variable.sk',     foreground: 'ffa657'                    },
            { token: 'regexp',          foreground: '7ee787'                    }, /* &colour codes     */
        ],
        colors: {
            'editor.background':              '#0d1117',
            'editor.foreground':              '#c9d1d9',
            'editor.lineHighlightBackground': '#161b2280',
            'editor.selectionBackground':     '#388bfd3d',
            'editor.inactiveSelectionBackground': '#388bfd26',
            'editorLineNumber.foreground':    '#484f58',
            'editorLineNumber.activeForeground': '#8b949e',
            'editorGutter.background':        '#161b22',
            'editorCursor.foreground':        '#58a6ff',
            'editorWhitespace.foreground':    '#484f58',
            'editorIndentGuide.background':   '#21262d',
            'editorIndentGuide.activeBackground': '#30363d',
            'editor.wordHighlightBackground': '#388bfd26',
            'editorBracketMatch.background':  '#388bfd26',
            'editorBracketMatch.border':      '#388bfd',
            'scrollbarSlider.background':     '#484f5866',
            'scrollbarSlider.hoverBackground':'#484f58aa',
        }
    });

    /* GitHub Light */
    window.monaco.editor.defineTheme('github-light', {
        base: 'vs', inherit: false,
        rules: [
            { token: '',                foreground: '24292e'                    },
            { token: 'comment',         foreground: '6a737d', fontStyle:'italic'},
            { token: 'string',          foreground: '032f62'                    },
            { token: 'number',          foreground: '005cc5'                    },
            { token: 'keyword',         foreground: 'd73a49', fontStyle:'bold'  },
            { token: 'keyword.control', foreground: 'd73a49'                    },
            { token: 'type',            foreground: '6f42c1'                    },
            { token: 'constant',        foreground: '005cc5'                    },
            { token: 'operators',       foreground: 'd73a49'                    },
            { token: 'variable.sk',     foreground: 'e36209'                    },
            { token: 'regexp',          foreground: '22863a'                    },
        ],
        colors: {
            'editor.background':              '#ffffff',
            'editor.foreground':              '#24292e',
            'editor.lineHighlightBackground': '#f6f8fa',
            'editor.selectionBackground':     '#0366d625',
            'editor.inactiveSelectionBackground': '#0366d614',
            'editorLineNumber.foreground':    '#a8b3be',
            'editorLineNumber.activeForeground': '#57606a',
            'editorGutter.background':        '#eaeef2',
            'editorCursor.foreground':        '#044289',
            'editorWhitespace.foreground':    '#d1d5da',
            'editorIndentGuide.background':   '#eff2f5',
            'editorIndentGuide.activeBackground': '#d1d5da',
            'editor.wordHighlightBackground': '#34d05826',
            'editorBracketMatch.background':  '#34d05826',
            'editorBracketMatch.border':      '#34d058',
            'scrollbarSlider.background':     '#959da566',
            'scrollbarSlider.hoverBackground':'#959da5aa',
        }
    });

    /* Keep the old names as aliases so existing settings & marketplace packs
       that reference 'skript-dark' / 'skript-light' still resolve correctly. */
    var _skInitialPack = (SK_SYNTAX_PACKS[_loadSkSettings().syntax] || SK_SYNTAX_PACKS.classic).rules;
    window.monaco.editor.defineTheme('skript-dark',  { base:'vs-dark', inherit:true, rules:_skInitialPack, colors:{} });
    window.monaco.editor.defineTheme('skript-light', { base:'vs',      inherit:true, rules:_skInitialPack, colors:{} });

    /* Completions */
    if(window._mlpSkCompletionRegistered) return;
    window._mlpSkCompletionRegistered = true;

    var SK_KEYWORDS = ['on','if','else if','else','loop','while','wait','stop','cancel event','return','trigger','command','options','function','import'];
    var SK_EFFECTS  = ['set','add','remove','delete','give','take','send','broadcast','teleport','kill','damage','heal','spawn','drop','apply','execute','make','clear','run','open','close','play','log','format slot'];
    var SK_TYPES    = ['player','entity','item','block','world','location','number','integer','text','boolean','list'];
    var SK_EVENTS   = ['join','quit','death','respawn','break','place','interact','chat','move','damage','drop','pickup','right click','left click','server start','first join'];
    var SK_SNIPPETS_COMP = [
        { label:'on join',       insertText:'on join:\n\t${1:send "Hello!" to player}' },
        { label:'on death',      insertText:'on death of player:\n\t${1:broadcast "%victim% died!"}' },
        { label:'command',       insertText:'command /${1:name}:\n\ttrigger:\n\t\t${2:send "Hello!" to player}' },
        { label:'if',            insertText:'if ${1:condition}:\n\t${2:send "yes" to player}' },
        { label:'if/else',       insertText:'if ${1:condition}:\n\t${2:send "yes" to player}\nelse:\n\t${3:send "no" to player}' },
        { label:'loop all players', insertText:'loop all players:\n\t${1:send "Hello!" to loop-player}' },
        { label:'function',      insertText:'function ${1:name}(${2:p: player}):\n\t${3:send "Hello!" to {_p}}' },
        { label:'open chest gui', insertText:'open chest gui with ${1:3} rows named "&8${2:Menu}" to player\nwait 1 tick\nformat slot ${3:0} of player with ${4:emerald} named "${5:Item}" to close' },
    ];

    window.monaco.languages.registerCompletionItemProvider('skript', {
        triggerCharacters: [' '],
        provideCompletionItems: function(model, position){
            var word = model.getWordUntilPosition(position);
            var range = { startLineNumber:position.lineNumber, endLineNumber:position.lineNumber, startColumn:word.startColumn, endColumn:word.endColumn };
            var K  = window.monaco.languages.CompletionItemKind;
            var IT = window.monaco.languages.CompletionItemInsertTextRule;
            var suggestions = [];
            SK_KEYWORDS.forEach(function(kw){ suggestions.push({ label:kw, kind:K.Keyword, insertText:kw, range:range }); });
            SK_EFFECTS.forEach(function(e){ suggestions.push({ label:e, kind:K.Function, insertText:e, range:range }); });
            SK_TYPES.forEach(function(t){ suggestions.push({ label:t, kind:K.Class, insertText:t, range:range }); });
            SK_EVENTS.forEach(function(ev){ suggestions.push({ label:'on '+ev, kind:K.Event, insertText:'on '+ev+':\n\t', insertTextRules:IT.InsertAsSnippet, range:range }); });
            SK_SNIPPETS_COMP.forEach(function(sn){ suggestions.push({ label:sn.label, kind:K.Snippet, insertText:sn.insertText, insertTextRules:IT.InsertAsSnippet, range:range }); });
            /* Word-based */
            var text=model.getValue(), words=text.match(/[a-zA-Z_]\w*/g)||[], seen={};
            words.forEach(function(w){ if(seen[w]||w.length<3) return; seen[w]=true; suggestions.push({ label:w, kind:K.Text, insertText:w, range:range }); });
            return { suggestions:suggestions };
        }
    });
}

/* ── Mount Monaco ───────────────────────────────────────── */
function mountSkMonaco(code){
    if(!window.monaco) return;
    var container = $sk('mlp-sk-editor');
    if(!container) return;
    if(!window.MonacoEnvironment){
        window.MonacoEnvironment = { getWorkerUrl: function(){ return 'data:text/javascript;charset=utf-8,'+encodeURIComponent('self.onmessage=function(){};'); } };
    }
    _registerSkLanguage();
    if(skEditor){ skEditor.setValue(code); return; }
    var _skMountSettings = _loadSkSettings();
    skEditor = window.monaco.editor.create(container, {
        value:       code,
        language:    'skript',
        theme:       _skMountSettings.theme === 'light' ? 'github-light' : 'github-dark',
        fontSize:    _skMountSettings.fontSize || 13,
        lineHeight:  21,
        fontFamily:  _skMountSettings.fontFamily || "'JetBrains Mono','Fira Code','Consolas',monospace",
        minimap:     { enabled:false },
        scrollBeyondLastLine: false,
        automaticLayout: true,
        wordWrap:    'on',
        renderLineHighlight: 'line',
        cursorBlinking: 'smooth',
        smoothScrolling: true,
        folding:     true,
        tabSize:     4,
        insertSpaces: true,
        renderWhitespace: 'selection',
        suggestOnTriggerCharacters: true,
        quickSuggestions: { other:true, comments:false, strings:false },
        quickSuggestionsDelay: 80,
        wordBasedSuggestions: 'off',
        bracketPairColorization: { enabled:true },
        padding: { top:10, bottom:10 },
    });
    skEditor.onDidChangeCursorPosition(function(e){
        var el=$sk('mlp-sk-status-pos');
        if(el) el.textContent='Ln '+e.position.lineNumber+', Col '+e.position.column;
    });
    skEditor.onDidChangeModelContent(function(){
        _skUnsaved=true; setSkSave('● Unsaved');
    });
    skEditor.addCommand(window.monaco.KeyMod.CtrlCmd|window.monaco.KeyCode.KeyS, skSave);
}

/* ── Ace Editor fallback when Monaco can't load (mobile) ─────── */
function skInstallAceFallback(initialCode){
    var container=$sk('mlp-sk-editor');
    if(!container||skEditor) return;
    container.innerHTML='';
    container.style.cssText='width:100%;height:100%;position:relative;overflow:hidden;';
    var ACE_BASE='https://cdnjs.cloudflare.com/ajax/libs/ace/1.32.6/';
    function loadScript(src,cb){
        if(document.querySelector('script[src="'+src+'"]')){ cb&&cb(); return; }
        var s=document.createElement('script'); s.src=src; s.async=false; s.onload=cb||null;
        document.head.appendChild(s);
    }
    function initAce(){
        var ace=window.ace;
        if(!ace){ skInstallBareFallback(initialCode); return; }
        ace.config.set('basePath',ACE_BASE);
        ace.config.set('workerPath',ACE_BASE);
        ace.config.set('modePath',ACE_BASE);
        ace.config.set('themePath',ACE_BASE);
        var aceEditor=ace.edit(container);
        aceEditor.setTheme('ace/theme/monokai');
        aceEditor.session.setMode('ace/mode/text');
        aceEditor.setValue(initialCode||'',-1);
        aceEditor.setOptions({ fontSize:'14px', showPrintMargin:false, tabSize:4, useSoftTabs:true, wrap:false });
        aceEditor.renderer.setScrollMargin(10,10,0,0);
        aceEditor.commands.addCommand({ name:'save', bindKey:{ win:'Ctrl-S', mac:'Command-S' }, exec:skSave });
        aceEditor.session.on('change',function(){ _skUnsaved=true; setSkSave('● Unsaved'); });
        aceEditor.selection.on('changeCursor',function(){
            var p=aceEditor.getCursorPosition();
            var el=$sk('mlp-sk-status-pos');
            if(el) el.textContent='Ln '+(p.row+1)+', Col '+(p.column+1);
        });
        skEditor={
            getValue:                 function(){ return aceEditor.getValue(); },
            setValue:                 function(v){ aceEditor.setValue(v||'',-1); },
            setScrollPosition:        function(){ aceEditor.scrollToLine(0,false,false); },
            focus:                    function(){ aceEditor.focus(); },
            layout:                   function(){ aceEditor.resize(); },
            getModel:                 function(){ return null; },
            getSelection:             function(){
                var r=aceEditor.getSelectionRange();
                return { startLineNumber:r.start.row+1, startColumn:r.start.column+1, endLineNumber:r.end.row+1, endColumn:r.end.column+1 };
            },
            executeEdits:             function(src,edits){
                if(!edits||!edits.length) return;
                var text=edits[0].text||'';
                aceEditor.session.replace(aceEditor.getSelectionRange(),text);
                aceEditor.clearSelection();
            },
            updateOptions:            function(opts){
                if(opts.fontSize) aceEditor.setFontSize(opts.fontSize);
                if(opts.fontFamily) aceEditor.container.style.fontFamily=opts.fontFamily;
            },
            onDidChangeCursorPosition:function(){},
            onDidChangeModelContent:  function(){},
            addCommand:               function(){},
            dispose:                  function(){ aceEditor.destroy(); }
        };
        monacoReady=true;
    }
    loadScript(ACE_BASE+'ace.min.js',function(){
        loadScript(ACE_BASE+'theme-monokai.min.js',function(){ initAce(); });
    });
}
function skInstallBareFallback(initialCode){
    var container=$sk('mlp-sk-editor'); if(!container) return;
    container.innerHTML='';
    var ta=document.createElement('textarea');
    ta.value=initialCode||''; ta.spellcheck=false;
    ta.style.cssText='width:100%;height:100%;box-sizing:border-box;background:#1e1e1e;color:#d4d4d4;border:none;outline:none;resize:none;padding:14px 16px;font-family:"JetBrains Mono","Fira Code","Consolas",monospace;font-size:14px;line-height:22px;caret-color:#22c55e;';
    ta.addEventListener('keydown',function(e){
        if(e.key==='Tab'){ e.preventDefault(); var s=ta.selectionStart; ta.value=ta.value.substring(0,s)+'    '+ta.value.substring(ta.selectionEnd); ta.selectionStart=ta.selectionEnd=s+4; }
        if((e.ctrlKey||e.metaKey)&&e.key==='s'){ e.preventDefault(); skSave(); }
    });
    ta.addEventListener('input',function(){ _skUnsaved=true; setSkSave('● Unsaved'); });
    container.appendChild(ta);
    var fakeRange={ startLineNumber:1,startColumn:1,endLineNumber:1,endColumn:1 };
    skEditor={
        getValue:function(){ return ta.value; }, setValue:function(v){ ta.value=v||''; },
        setScrollPosition:function(){}, focus:function(){ ta.focus(); }, layout:function(){},
        getModel:function(){ return null; }, getSelection:function(){ return fakeRange; },
        executeEdits:function(src,edits){ if(edits&&edits[0]){ var s=ta.selectionStart; ta.value=ta.value.substring(0,s)+(edits[0].text||'')+ta.value.substring(ta.selectionEnd); } },
        updateOptions:function(){},
        onDidChangeCursorPosition:function(){}, onDidChangeModelContent:function(){},
        addCommand:function(){}, dispose:function(){}
    };
    monacoReady=true;
}

function waitForMonacoThenMountSk(code){
    var tries=0;
    var timer=setInterval(function(){
        if(window.monaco){ clearInterval(timer); monacoReady=true; mountSkMonaco(code); return; }
        /* After ~5 s give up on Monaco and fall back to the lightweight ICE textarea editor */
        if(++tries>=25){ clearInterval(timer); skInstallBareFallback(code); }
    }, 200);
}

/* ── Full Minecraft item/enchant/effect dictionary (open-source) ──────────
   Our hand-written lists above only cover common cases, so pull the real,
   complete official ID lists from "minecraft-data" (PrismarineJS, MIT
   licensed, the same dataset used by Mineflayer and other MC bots/tools)
   via a public CDN. This runs once in the background; until it resolves
   (or if it fails, e.g. offline), the curated lists above are used as a
   safe fallback so validation always keeps working. */
var _skMcDataLoaded = false;
var SK_DICT_CACHE_VERSION = 'v1';
var SK_DICT_CACHE_TTL_MS = 7 * 24 * 60 * 60 * 1000; /* 7 days */

/* Small helpers around localStorage so a fetched dictionary only needs to be
   downloaded once per cache TTL, not on every page load. Any storage failure
   (quota, privacy mode, disabled storage, etc.) must never break anything —
   it just means we skip caching and fetch fresh each time. */
function _skDictCacheGet(key){
    try {
        var raw = localStorage.getItem('mlp_sk_dict_' + key);
        if(!raw) return null;
        var parsed = JSON.parse(raw);
        if(!parsed || parsed.v !== SK_DICT_CACHE_VERSION) return null;
        if(!parsed.t || (Date.now() - parsed.t) > SK_DICT_CACHE_TTL_MS) return null;
        return parsed.data || null;
    } catch(e){ return null; }
}
function _skDictCacheSet(key, data){
    try {
        localStorage.setItem('mlp_sk_dict_' + key, JSON.stringify({ v: SK_DICT_CACHE_VERSION, t: Date.now(), data: data }));
    } catch(e){ /* storage full/unavailable — fine, just skip caching */ }
}

function _skLoadFullMcDictionary(forceRefresh){
    if(_skMcDataLoaded && !forceRefresh) return;

    var cached = forceRefresh ? null : _skDictCacheGet('mcdata');
    if(cached){
        (cached.items || []).forEach(function(n){ if(SK_KNOWN_ITEMS.indexOf(n) === -1) SK_KNOWN_ITEMS.push(n); });
        (cached.enchants || []).forEach(function(n){ if(SK_KNOWN_ENCHANTS.indexOf(n) === -1) SK_KNOWN_ENCHANTS.push(n); });
        (cached.effects || []).forEach(function(n){ if(SK_KNOWN_POTION_EFFECTS.indexOf(n) === -1) SK_KNOWN_POTION_EFFECTS.push(n); });
        _skMcDataLoaded = true;
        return;
    }

    var base = 'https://cdn.jsdelivr.net/npm/minecraft-data@3/minecraft-data/data/pc/1.20/';
    Promise.all([
        fetch(base + 'items.json').then(function(r){ return r.ok ? r.json() : []; }).catch(function(){ return []; }),
        fetch(base + 'enchantments.json').then(function(r){ return r.ok ? r.json() : []; }).catch(function(){ return []; }),
        fetch(base + 'effects.json').then(function(r){ return r.ok ? r.json() : []; }).catch(function(){ return []; })
    ]).then(function(results){
        try {
            var itemsData = results[0] || [], enchData = results[1] || [], effData = results[2] || [];

            var itemNames = itemsData.length ? itemsData.map(function(it){ return String(it.name || '').toLowerCase(); }).filter(Boolean) : [];
            var enchNames = enchData.length ? enchData.map(function(e){ return String(e.name || '').toLowerCase(); }).filter(Boolean) : [];
            var effNames  = effData.length  ? effData.map(function(e){ return String(e.name || e.displayName || '').toLowerCase().replace(/\s+/g, '_'); }).filter(Boolean) : [];

            itemNames.forEach(function(n){ if(SK_KNOWN_ITEMS.indexOf(n) === -1) SK_KNOWN_ITEMS.push(n); });
            enchNames.forEach(function(n){ if(SK_KNOWN_ENCHANTS.indexOf(n) === -1) SK_KNOWN_ENCHANTS.push(n); });
            effNames.forEach(function(n){ if(SK_KNOWN_POTION_EFFECTS.indexOf(n) === -1) SK_KNOWN_POTION_EFFECTS.push(n); });

            _skMcDataLoaded = itemNames.length > 0 || enchNames.length > 0 || effNames.length > 0;
            if(_skMcDataLoaded){
                _skDictCacheSet('mcdata', { items: itemNames, enchants: enchNames, effects: effNames });
                /* Re-run whichever check is currently visible so results reflect the
                   fuller dictionary without the user needing to retype anything. */
            }
        } catch(mergeErr){
            /* Merge failure just means we keep the curated fallback lists — never fatal. */
        }
    }).catch(function(){
        /* Network/CDN failure — silently keep using the curated fallback lists. */
    });
}
_skLoadFullMcDictionary();

/* ── Real Skript language keywords (open-source) ───────────────────────────
   Same idea as the Minecraft dictionary above, but for Skript's own syntax
   words (effects/conditions like "broadcast", "teleport", "enchant", etc.).
   Pulled from the official SkriptLang/Skript GitHub repo's english.lang file
   (MIT licensed) via jsDelivr's GitHub CDN mirror, which serves raw repo
   files with proper CORS headers. We don't parse the full grammar — just
   extract frequently-repeated lowercase words, since real syntax keywords
   naturally reappear across many lang entries while stray/one-off English
   words in descriptions do not. Curated list above remains the fallback. */
var _skLangWordsLoaded = false;
function _skLoadSkriptLangWords(forceRefresh){
    if(_skLangWordsLoaded && !forceRefresh) return;

    var cachedWords = forceRefresh ? null : _skDictCacheGet('langwords');
    if(cachedWords){
        cachedWords.forEach(function(w){ if(SK_KNOWN_SKRIPT_WORDS.indexOf(w) === -1) SK_KNOWN_SKRIPT_WORDS.push(w); });
        _skLangWordsLoaded = true;
        return;
    }

    var url = 'https://cdn.jsdelivr.net/gh/SkriptLang/Skript@master/src/main/resources/lang/english.lang';
    fetch(url).then(function(r){ return r.ok ? r.text() : ''; }).then(function(text){
        try {
            if(!text) return;
            var counts = {};
            var words = text.toLowerCase().match(/[a-z]{3,}/g) || [];
            words.forEach(function(w){ counts[w] = (counts[w] || 0) + 1; });

            var STOPWORDS = ['the','and','for','are','was','were','with','from','that','this',
                'have','has','not','you','your','can','will','into','onto','than','then','when',
                'where','which','who','what','how','all','any','out','over','only','also','use',
                'used','using','one','two','three','four','five','number','string','value',
                'default','optional','see','example','note','type','types','name','names'];

            var newWords = [];
            Object.keys(counts).forEach(function(w){
                if(counts[w] >= 4 && STOPWORDS.indexOf(w) === -1 && SK_KNOWN_SKRIPT_WORDS.indexOf(w) === -1){
                    SK_KNOWN_SKRIPT_WORDS.push(w);
                    newWords.push(w);
                }
            });

            _skLangWordsLoaded = true;
            if(newWords.length) _skDictCacheSet('langwords', newWords);
        } catch(parseErr){
            /* Parsing failure just means we keep the curated fallback list — never fatal. */
        }
    }).catch(function(){
        /* Network/CDN failure — silently keep using the curated fallback list. */
    });
}
_skLoadSkriptLangWords();

/* ── Manual "refresh dictionary" control ───────────────────
   Lets users force re-download the Minecraft/Skript dictionaries before the
   7-day cache TTL expires, e.g. right after a Minecraft/Skript update adds
   new items or syntax. */
(function(){
    var btn = $sk('mlp-sk-refresh-dict-btn');
    if(!btn) return;
    btn.addEventListener('click', function(){
        btn.disabled = true;
        var original = btn.textContent;
        btn.textContent = '↻ Refreshing…';
        try {
            _skMcDataLoaded = false;
            _skLangWordsLoaded = false;
            _skLoadFullMcDictionary(true);
            _skLoadSkriptLangWords(true);
        } catch(refreshErr){
            /* Never let a refresh failure break the editor. */
        }
        setTimeout(function(){
            btn.disabled = false;
            btn.textContent = original;
            if(typeof skToast === 'function') skToast('Dictionary refreshed', 'succ');
        }, 1200);
    });
})();

/* ── Resizer ────────────────────────────────────────────── */
(function(){
    var resizer = $sk('mlp-sk-resizer');
    var edWrap  = $sk('mlp-sk-editor-wrap');
    var content = $sk('mlp-sk-content-area');
    if(!resizer||!edWrap||!content) return;
    var dragging=false, startY=0, startH=0;
    resizer.addEventListener('mousedown', function(e){ dragging=true; startY=e.clientY; startH=edWrap.getBoundingClientRect().height; resizer.classList.add('mlp-sk-dragging'); document.body.style.cursor='row-resize'; document.body.style.userSelect='none'; e.preventDefault(); });
    document.addEventListener('mousemove', function(e){ if(!dragging) return; var dy=e.clientY-startY; var totalH=content.getBoundingClientRect().height; var newH=Math.max(80,Math.min(totalH-80,startH+dy)); edWrap.style.flex='none'; edWrap.style.height=newH+'px'; });
    document.addEventListener('mouseup', function(){ if(!dragging) return; dragging=false; resizer.classList.remove('mlp-sk-dragging'); document.body.style.cursor=''; document.body.style.userSelect=''; if(skEditor) skEditor.layout(); });
})();

/* ── Fullscreen ─────────────────────────────────────────── */
function toggleSkFullscreen(){
    var overlay = $sk('mlp-skript-overlay');
    if(!overlay) return;
    var isFs = overlay.classList.toggle('mlp-sk-fullscreen');
    var btn  = $sk('mlp-sk-fullscreen-btn');
    if(btn){
        btn.title = isFs ? 'Exit fullscreen' : 'Toggle fullscreen (Ctrl+Shift+F)';
        btn.innerHTML = isFs
            ? '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 14 10 14 10 20"/><polyline points="20 10 14 10 14 4"/><line x1="10" y1="14" x2="3" y2="21"/><line x1="21" y1="3" x2="14" y2="10"/></svg>'
            : '<svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>';
    }
    if(skEditor) setTimeout(function(){ skEditor.layout(); }, 50);
}

/* ── Splash ─────────────────────────────────────────────── */
function _showSkSplash(overlay){
    overlay.classList.add('mlp-sk-active');
    var splash = $sk('mlp-sk-splash');
    if(!splash) return;
    splash.classList.remove('mlp-sk-splash-out');
    splash.style.opacity='1'; splash.style.pointerEvents='all';
    var logo = $sk('mlp-sk-splash-logo');
    if(logo){ var c=logo.cloneNode(true); logo.parentNode.replaceChild(c,logo); }
    setTimeout(function(){
        var s=$sk('mlp-sk-splash');
        if(s){ s.classList.add('mlp-sk-splash-out'); setTimeout(function(){ var s2=$sk('mlp-sk-splash'); if(s2){ s2.style.opacity='0'; s2.style.pointerEvents='none'; } },380); }
        /* Auto-initialize the embedded Minecraft preview */
        setTimeout(function(){ if(typeof _skOpenMcView === 'function') _skOpenMcView(); }, 420);
    }, 1600);
}

/* ── Open / Close editor ─────────────────────────────────── */
window.openSkriptEditor = function(projectId){
    var p = getProject(projectId);
    if(!p || p.type !== 'skript') return;
    _skActiveId = projectId;
    _skUnsaved  = false;

    var nameEl = $sk('mlp-sk-name');
    if(nameEl) nameEl.textContent = p.name || 'Untitled';

    var overlay = $sk('mlp-skript-overlay');
    if(overlay) _showSkSplash(overlay);

    document.documentElement.classList.add('mlp-sk-editor-active');
    setSkSave(''); setSkStatus('Ready');
    clearSkOutput();
    appendSkOutput('# C-SK Editor — type /command on the input to test, or host a test visual server to test chat, items, and scoreboard and such.', 'mlp-sk-out-info');

    _skInitFiles(p);
    var activeCode = _skFiles[_skActiveFile] || '';

    /* Mount/update Monaco */
    if(monacoReady && window.monaco){
        if(!skEditor){ mountSkMonaco(activeCode); }
        else { skEditor.setValue(activeCode); skEditor.setScrollPosition({scrollTop:0}); var model=skEditor.getModel(); if(model&&window.monaco) window.monaco.editor.setModelLanguage(model,'skript'); }
    } else {
        waitForMonacoThenMountSk(activeCode);
    }

    /* Wire up events */
    var back        = $sk('mlp-sk-back');
    var saveBtn     = $sk('mlp-sk-save');
    var exportBtn   = $sk('mlp-sk-export');
    var fsBtn       = $sk('mlp-sk-fullscreen-btn');
    var clearBtn    = $sk('mlp-sk-clear-btn');
    var newfileBtn  = $sk('mlp-sk-newfile-btn');
    var newdirBtn   = $sk('mlp-sk-newdir-btn');
    var uploadBtn   = $sk('mlp-sk-upload-btn');
    var uploadInp   = $sk('mlp-sk-upload-input');
    var addonBtn    = $sk('mlp-sk-addon-btn');
    var addonClose  = $sk('mlp-sk-addon-close');
    var snippetsBtn = $sk('mlp-sk-snippets-btn');
    var copyBtn     = $sk('mlp-sk-copy-btn');
    var tabOutBtn   = $sk('mlp-sk-tab-output');
    var chatClose   = $sk('mlp-sk-chat-close');
    var chatSend    = $sk('mlp-sk-chat-send');
    var chatInput   = $sk('mlp-sk-chat-input');
    var chatOverlay = $sk('mlp-sk-chat-overlay');
    var chatFab     = $sk('mlp-sk-chat-fab');
    var sidebarBack = $sk('mlp-sk-sidebar-back-btn');
    var consoleRun      = $sk('mlp-sk-console-run');
    var consoleInput    = $sk('mlp-sk-console-input');
    var joinBtn         = $sk('mlp-sk-join-btn');
    var leaveBtn        = $sk('mlp-sk-leave-btn');
    var permsBtn        = $sk('mlp-sk-perms-btn');
    var consoleToggleBtn = $sk('mlp-sk-console-toggle-btn');
    var permsPanel      = $sk('mlp-sk-perms-panel');
    var permsAddInput   = $sk('mlp-sk-perms-add-input');
    var permsAddBtn     = $sk('mlp-sk-perms-add-btn');
    var permsClearBtn   = $sk('mlp-sk-perms-clear-btn');
    var permsCloseBtn   = $sk('mlp-sk-perms-close-btn');
    var mcChatInput     = $sk('mlp-sk-mc-chat-input');
    var mcViewBtn       = $sk('mlp-sk-mcview-btn');
    var mcViewPanel     = $sk('mlp-sk-mcview-panel');
    var mcViewClose     = $sk('mlp-sk-mcview-close');
    var mcChatSend      = $sk('mlp-sk-mc-chat-send');
    var opInput         = $sk('mlp-sk-op-input');
    var opRun           = $sk('mlp-sk-op-run');
    var opClose         = $sk('mlp-sk-op-close');
    var usernameOk      = $sk('mlp-sk-username-ok');
    var usernameCancel  = $sk('mlp-sk-username-cancel');
    var usernameField   = $sk('mlp-sk-username-field');
    var usernameModal   = $sk('mlp-sk-username-modal');
    var settingsBtn     = $sk('mlp-sk-settings-btn');
    var settingsCloseX  = null;
    var guiBuilderBtn   = $sk('mlp-sk-guibuilder-btn');
    var gbCloseBtn      = $sk('mlp-sk-gb-close');
    var gbInsertBtn     = $sk('mlp-sk-gb-insert');
    var gbApplySlotBtn  = $sk('mlp-sk-gb-apply-slot');
    var gbClearSlotBtn  = $sk('mlp-sk-gb-clear-slot');
    var gbSizeSel       = $sk('mlp-sk-gb-size');
    var marketApiInstallBtn = $sk('mlp-sk-market-api-install');

    function wire(el, ev, fn){ if(el && !el._skWired){ el.addEventListener(ev, fn); el._skWired=true; } }

    /* ── Settings, Marketplace tabs, GUI Builder wiring ── */
    _skApplyAllSettings();
    wire(settingsBtn, 'click', _skOpenSettings);
    _skWireSettingsControls();
    if(!window._skMarketTabsWired){
        window._skMarketTabsWired = true;
        document.querySelectorAll('.mlp-sk-market-tab').forEach(function(tabEl){
            tabEl.addEventListener('click', function(){ _skMarketSwitchTab(tabEl.getAttribute('data-market-tab')); });
        });
    }
    wire(marketApiInstallBtn, 'click', function(){
        var ta = $sk('mlp-sk-market-api-input');
        if(ta && ta.value.trim()) _skInstallAddonManifest(ta.value.trim());
    });
    wire(guiBuilderBtn, 'click', _skOpenGuiBuilder);
    wire(gbCloseBtn, 'click', _skCloseGuiBuilder);
    wire(gbInsertBtn, 'click', _skGbInsertCode);
    wire(gbApplySlotBtn, 'click', _skGbApplySlot);
    wire(gbClearSlotBtn, 'click', _skGbClearSlot);
    wire(gbSizeSel, 'change', function(){ _skGbSize = parseInt(this.value,10)||27; _skGbSlots = {}; _skRenderGbGrid(); });

    wire(back,       'click', window.closeSkriptEditor);
    wire(saveBtn,    'click', skSave);
    wire(exportBtn,  'click', skExport);
    wire(fsBtn,      'click', toggleSkFullscreen);
    wire(clearBtn,   'click', clearSkOutput);
    wire(newfileBtn, 'click', function() { _skNewFile(); });
    wire(newdirBtn,  'click', function() { _skNewDirectory(); });
    wire(sidebarBack,'click', window.closeSkriptEditor);
    wire(addonBtn,   'click', _openSkAddons);
    wire(addonClose, 'click', _closeSkAddons);
    wire(snippetsBtn,'click', function(){ var p=$sk('mlp-sk-snippets-panel'); if(p&&p.classList.contains('mlp-sk-snippets-open')) _closeSkSnippets(); else _openSkSnippets(); });
    wire(copyBtn,    'click', skCopyCode);
    wire(tabOutBtn,  'click', function(){ _switchOutTab('output'); });
    wire(consoleRun, 'click', _skRunConsoleInput);
    _skWireGuiClicks();
    _skWireInvClicks();
    _skWireSlotTooltips();
    if(consoleInput && !consoleInput._skWired){
        consoleInput.addEventListener('keydown', function(e){ if(e.key === 'Enter'){ e.preventDefault(); _skRunConsoleInput(); } });
        consoleInput._skWired = true;
    }
    wire(chatClose,  'click', _closeSkChat);
    wire(chatSend,   'click', _sendSkChat);
    wire(chatOverlay,'click', _closeSkChat);

    if(chatInput && !chatInput._skWired){
        chatInput.addEventListener('keydown', function(e){ if((e.ctrlKey||e.metaKey)&&e.key==='Enter'){ e.preventDefault(); _sendSkChat(); } });
        chatInput._skWired = true;
    }

    if(uploadBtn && !uploadBtn._skWired){
        uploadBtn.addEventListener('click', function(){ if(uploadInp) uploadInp.click(); }); uploadBtn._skWired=true;
    }
    if(uploadInp && !uploadInp._skWired){
        uploadInp.addEventListener('change', function(){
            var files = Array.from(uploadInp.files||[]);
            files.forEach(function(file){
                var reader = new FileReader();
                reader.onload = function(ev){ _skFiles[file.name]=ev.target.result; _skFileOrder.push(file.name); _skUnsaved=true; setSkSave('● Unsaved'); _skRenderSidebarFiles(); skToast('Uploaded ' + file.name, 'succ', 2000); };
                reader.readAsText(file);
            });
            uploadInp.value='';
        }); uploadInp._skWired=true;
    }

    /* ── Server join / leave / perms button wiring ── */
    wire(joinBtn,  'click', _skOpenJoinModal);
    wire(leaveBtn, 'click', _skLeaveServer);
    wire(permsBtn, 'click', _skOpenPermsPanel);
    var rejoinBtn = $sk('mlp-sk-rejoin-btn');
    wire(rejoinBtn, 'click', function(){
        /* Reset joined state so _skOpenMcView auto-joins fresh */
        _skServerJoined = false;
        _skOpenMcView();
    });
    var respawnBtn = $sk('mlp-sk-mcview-respawn-btn');
    wire(respawnBtn, 'click', function(){ _skMcViewRespawn(); });
    wire(consoleToggleBtn, 'click', _skToggleConsolePanel);
    wire(opClose, 'click', function(){
        if(_skConsolePanelOpen) _skToggleConsolePanel();
    });

    /* Permissions panel controls */
    wire(permsCloseBtn, 'click', _skClosePermsPanel);
    wire(mcViewBtn, 'click', _skOpenMcView);
    wire(mcViewClose, 'click', _skCloseMcView);
    if(mcViewPanel && !mcViewPanel._skMcViewWired){
        mcViewPanel.addEventListener('click', function(e){ if(e.target === mcViewPanel) _skCloseMcView(); });
        mcViewPanel._skMcViewWired = true;
    }
    wire(permsClearBtn, 'click', function(){
        _skPlayerPerms = [];
        _skRenderPermsPanel();
    });
    wire(permsAddBtn, 'click', function(){
        var inp = $sk('mlp-sk-perms-add-input');
        if(!inp) return;
        _skAddPerm(inp.value);
        inp.value = '';
        inp.focus();
    });
    if(permsAddInput && !permsAddInput._skWired){
        permsAddInput.addEventListener('keydown', function(e){
            if(e.key === 'Enter'){
                e.preventDefault();
                _skAddPerm(permsAddInput.value);
                permsAddInput.value = '';
            }
            if(e.key === 'Escape'){ e.preventDefault(); _skClosePermsPanel(); }
        });
        permsAddInput._skWired = true;
    }
    /* Close perms panel on backdrop click */
    if(permsPanel && !permsPanel._skWired){
        permsPanel.addEventListener('click', function(e){
            if(e.target === permsPanel) _skClosePermsPanel();
        });
        permsPanel._skWired = true;
    }

    /* Username modal confirm/cancel */
    function _doJoinFromModal(){
        var val = usernameField ? usernameField.value.trim() : '';
        if(!val){ if(usernameField) usernameField.focus(); return; }
        _skCloseJoinModal();
        _skJoinServer(val);
    }
    if(usernameOk && !usernameOk._skWired){
        usernameOk.addEventListener('click', _doJoinFromModal);
        usernameOk._skWired = true;
    }
    if(usernameCancel && !usernameCancel._skWired){
        usernameCancel.addEventListener('click', _skCloseJoinModal);
        usernameCancel._skWired = true;
    }
    if(usernameField && !usernameField._skWired){
        usernameField.addEventListener('keydown', function(e){
            if(e.key === 'Enter'){ e.preventDefault(); _doJoinFromModal(); }
            if(e.key === 'Escape'){ e.preventDefault(); _skCloseJoinModal(); }
        });
        usernameField._skWired = true;
    }
    /* Close modal on backdrop click */
    if(usernameModal && !usernameModal._skWired){
        usernameModal.addEventListener('click', function(e){
            if(e.target === usernameModal) _skCloseJoinModal();
        });
        usernameModal._skWired = true;
    }

    /* Minecraft chat bar wiring */
    if(mcChatSend && !mcChatSend._skWired){
        mcChatSend.addEventListener('click', function(){
            var inp = $sk('mlp-sk-mc-chat-input');
            if(!inp) return;
            var msg = inp.value;
            if(!msg.trim()) return;
            inp.value = '';
            _skSendServerChat(msg);
        });
        mcChatSend._skWired = true;
    }
    if(mcChatInput && !mcChatInput._skWired){
        mcChatInput.addEventListener('keydown', function(e){
            if(e.key === 'Enter'){
                e.preventDefault();
                var msg = mcChatInput.value;
                if(!msg.trim()) return;
                mcChatInput.value = '';
                _skSendServerChat(msg);
            }
        });
        mcChatInput._skWired = true;
    }

    /* Op-console wiring */
    wire(opRun, 'click', _skRunOpCommand);
    if(opInput && !opInput._skWired){
        opInput.addEventListener('keydown', function(e){
            if(e.key === 'Enter'){ e.preventDefault(); _skRunOpCommand(); }
        });
        opInput._skWired = true;
    }

    /* Sync server UI state in case editor was reopened while already joined */
    _skUpdateServerUI();

    /* Keyboard shortcuts */
    if(!window._skKeyWired){
        window._skKeyWired = true;
        document.addEventListener('keydown', function(e){
            var overlay2 = $sk('mlp-skript-overlay');
            if(!overlay2||!overlay2.classList.contains('mlp-sk-active')) return;
            if((e.ctrlKey||e.metaKey)&&e.shiftKey&&e.key==='F'){ e.preventDefault(); toggleSkFullscreen(); }
            if(e.key==='Escape'){
                var chatOpen    = $sk('mlp-sk-chat-sidebar')   && $sk('mlp-sk-chat-sidebar').classList.contains('mlp-sk-chat-open');
                var addonOpen   = $sk('mlp-sk-addon-panel')    && $sk('mlp-sk-addon-panel').classList.contains('mlp-sk-addon-open');
                var snippetOpen = $sk('mlp-sk-snippets-panel') && $sk('mlp-sk-snippets-panel').classList.contains('mlp-sk-snippets-open');
                var joinOpen    = $sk('mlp-sk-username-modal') && $sk('mlp-sk-username-modal').classList.contains('mlp-sk-modal-open');
                var permsOpen   = $sk('mlp-sk-perms-panel')    && $sk('mlp-sk-perms-panel').classList.contains('mlp-sk-panel-open');
                var settingsOpen = $sk('mlp-sk-settings-modal') && $sk('mlp-sk-settings-modal').classList.contains('mlp-sk-panel-open');
                var gbOpen       = $sk('mlp-sk-guibuilder-modal') && $sk('mlp-sk-guibuilder-modal').classList.contains('mlp-sk-panel-open');
                var mcViewOpen   = $sk('mlp-sk-mcview-panel')    && $sk('mlp-sk-mcview-panel').classList.contains('mlp-sk-panel-open');
                if(chatOpen || addonOpen || snippetOpen || joinOpen || permsOpen || settingsOpen || gbOpen || mcViewOpen){
                    _closeSkChat(); _closeSkAddons(); _closeSkSnippets(); _skCloseJoinModal(); _skClosePermsPanel(); _skCloseSettings(); _skCloseGuiBuilder(); _skCloseMcView();
                } else {
                    /* No sub-panel is open — Escape backs all the way out, same as the PHP editor. */
                    window.closeSkriptEditor();
                }
            }
        });
    }

    /* Mobile sidebar wiring (idempotent via _skWired pattern) */
    var sideToggle   = $sk('mlp-sk-sidebar-toggle');
    var sideCloseBtn = $sk('mlp-sk-sidebar-close');
    var mobOvl       = $sk('mlp-sk-sidebar-mob-overlay');
    if(sideToggle   && !sideToggle._skWired)   { sideToggle.addEventListener('click', _skOpenMobileSidebar);   sideToggle._skWired=true; }
    if(sideCloseBtn && !sideCloseBtn._skWired) { sideCloseBtn.addEventListener('click', _skCloseMobileSidebar); sideCloseBtn._skWired=true; }
    if(mobOvl       && !mobOvl._skWired)       { mobOvl.addEventListener('click', _skCloseMobileSidebar);       mobOvl._skWired=true; }

    /* JS-driven hamburger — beats any WordPress theme CSS */
    if(!window._skHamburgerWired){
        window._skHamburgerWired=true;
        function _skUpdateHamburger(){
            var btn=$sk('mlp-sk-sidebar-toggle'); if(!btn) return;
            btn.style.setProperty('display', window.innerWidth<=700?'inline-flex':'none', 'important');
        }
        _skUpdateHamburger();
        window.addEventListener('resize', _skUpdateHamburger);
    }

    setSkStatus('Ready'); setSkSave('');
};

window.closeSkriptEditor = function(){
    if(_skUnsaved){ if(!confirm('You have unsaved changes. Leave without saving?')) return; }
    var overlay = $sk('mlp-skript-overlay');
    if(overlay) overlay.classList.remove('mlp-sk-active');
    var splash = $sk('mlp-sk-splash');
    if(splash){ splash.classList.remove('mlp-sk-splash-out'); splash.style.opacity='0'; splash.style.pointerEvents='none'; }
    _closeSkChat();
    _closeSkAddons();
    _closeSkSnippets();
    _skCloseJoinModal();
    _skClosePermsPanel();
    _skCloseSettings();
    _skCloseGuiBuilder();
    /* Reset server state so the next open starts fresh */
    _skServerJoined   = false;
    _skServerUsername = 'Player';
    _skSimVars        = {};
    _skPlayerPerms    = [];
    _skPlayerIsOp     = false;
    MLP_SK_SAMPLE_VALUES['player']      = 'Admin';
    MLP_SK_SAMPLE_VALUES['loop-player'] = 'Admin';
    MLP_SK_SAMPLE_VALUES['sender']      = 'Admin';
    document.documentElement.classList.remove('mlp-sk-editor-active');
    _skActiveId = null;
    if(typeof window.mlpProjectsOpen === 'function'){
        window.mlpProjectsOpen();
    } else {
        var proj = document.getElementById('mlp-projects-overlay');
        if(proj){ proj.classList.remove('mlp-proj-hidden'); proj.style.display=''; document.body.style.overflow='hidden'; }
    }
};

window.mlpOpenSkriptEditor  = window.openSkriptEditor;
window.mlpCloseSkriptEditor = window.closeSkriptEditor;

/* ── Hook into the main plugin's universal project opener ────── */
/* Mirrors the same pattern used by the Python editor plugin.
   When the main plugin calls mlpOpenProjectInEditor(p) for a
   skript-type project, intercept it and open the Skript editor
   instead of falling through to the HTML editor. */
(function hookSkriptProjectOpen(){
    var _orig = null;
    var tries = 0;
    var t = setInterval(function(){
        if(typeof window.mlpOpenProjectInEditor === 'function' && !window._mlpSkHooked){
            _orig = window.mlpOpenProjectInEditor;
            window.mlpOpenProjectInEditor = function(p){
                if(p && p.type === 'skript'){
                    var projOverlay = document.getElementById('mlp-projects-overlay');
                    if(projOverlay) projOverlay.style.display = 'none';
                    window.mlpOpenSkriptEditor(p.id);
                } else {
                    _orig(p);
                }
            };
            window._mlpSkHooked = true;
            clearInterval(t);
        }
        if(++tries > 100) clearInterval(t);
    }, 150);
})();

/* ══════════════════════════════════════════════════════════════
   MLP-SK 3D MINECRAFT WORLD  —  Three.js r128 procedural terrain
   Click the world to capture the mouse, WASD/Arrows to walk,
   Space to jump, Esc or T to release pointer-lock.
══════════════════════════════════════════════════════════════ */
var _skMcWorld = null;

/* ── Smooth hash noise (no external dep) ─────────────────────── */
function _mc3H(a,b){var n=Math.sin(a*127.1+b*311.7)*43758.5453;return n-Math.floor(n);}
function _mc3N(x,z){
    var ix=Math.floor(x),iz=Math.floor(z),tx=x-ix,tz=z-iz;
    tx=tx*tx*(3-2*tx);tz=tz*tz*(3-2*tz);
    return _mc3H(ix,iz)*(1-tx)*(1-tz)+_mc3H(ix+1,iz)*tx*(1-tz)+
           _mc3H(ix,iz+1)*(1-tx)*tz+_mc3H(ix+1,iz+1)*tx*tz;
}
function _mc3Fbm(x,z){
    return _mc3N(x,z)*0.5+_mc3N(x*2.1,z*2.1)*0.25+_mc3N(x*4.3,z*4.3)*0.125;
}
function _mc3TH(x,z){return Math.round(_mc3Fbm(x*0.045,z*0.045)*22+7);}

/* ── Procedural 16×16 pixel texture ────────────────────────── */
function _mc3Tex(fn){
    var cv=document.createElement('canvas');cv.width=cv.height=16;
    var cx=cv.getContext('2d');
    for(var py=0;py<16;py++)for(var px=0;px<16;px++){
        var c=fn(px,py);
        cx.fillStyle='rgb('+Math.min(255,Math.max(0,c[0]|0))+','+
                             Math.min(255,Math.max(0,c[1]|0))+','+
                             Math.min(255,Math.max(0,c[2]|0))+')';
        cx.fillRect(px,py,1,1);
    }
    var t=new THREE.CanvasTexture(cv);
    t.magFilter=t.minFilter=THREE.NearestFilter;
    return t;
}
function _mc3J(v,a){return v+(Math.random()-0.5)*a;}


function _skInitMcWorld(){
    if(typeof THREE==='undefined'){
        setTimeout(function(){if(_skMcViewOpen)_skInitMcWorld();},300);
        return;
    }
    if(_skMcWorld) return;

    var worldEl=$sk('mlp-sk-mcview-world'), canvas=$sk('mlp-sk-mc3d-canvas');
    if(!worldEl||!canvas) return;
    worldEl.classList.add('mlp-mc3d-active');

    var W=worldEl.clientWidth||640, H=worldEl.clientHeight||400;

    /* Scene */
    var scene=new THREE.Scene();
    /* Minecraft plains sky: top #78A7FF, foggy horizon #A0C4FF */
    scene.background=new THREE.Color(0x78A7FF);
    scene.fog=new THREE.Fog(0xA0C4FF,22,52);

    var camera=new THREE.PerspectiveCamera(75,W/H,0.05,200);
    camera.rotation.order='YXZ';

    var renderer=new THREE.WebGLRenderer({canvas:canvas,antialias:false});
    renderer.setPixelRatio(1);
    renderer.setSize(W,H);

    /* Lighting */
    scene.add(new THREE.AmbientLight(0xffffff,0.55));
    var sun=new THREE.DirectionalLight(0xfff8e0,0.95);
    sun.position.set(60,120,50); scene.add(sun);
    var fill=new THREE.DirectionalLight(0xadd8e6,0.25);
    fill.position.set(-40,30,-60); scene.add(fill);

    /* ── Textures — Minecraft 1.8 accurate pixel-art, deterministic noise ──────
       All colours are sampled from the actual Minecraft 1.8 texture pack.
       _mc3H(a,b) is the pseudo-hash in this file (0..1, no Math.random). */

    /* Grass top — plains biome tint [89,125,39] */
    var tGT=_mc3Tex(function(px,py){
        var n=(_mc3H(px*31+7,py*17+3)-0.5)*16;
        return[89+n|0, 125+(n*0.9)|0, 39+(n*0.6)|0];
    });
    /* Grass side — green strip on top rows, dirt below */
    var tGS=_mc3Tex(function(px,py){
        var n=(_mc3H(px*29+11,py*23+5)-0.5)*18;
        if(py<4) return[89+(n*0.8)|0,125+(n*0.9)|0,39+(n*0.5)|0];
        return[134+n|0,96+(n*0.85)|0,67+(n*0.7)|0];
    });
    /* Dirt [134,96,67] */
    var tD=_mc3Tex(function(px,py){
        var n=(_mc3H(px*37+3,py*41+7)-0.5)*24;
        return[134+n|0,96+(n*0.85)|0,67+(n*0.75)|0];
    });
    /* Stone [125,125,125] with crack-like dark patches */
    var tSt=_mc3Tex(function(px,py){
        var n=(_mc3H(px*19+2,py*23+9)-0.5)*18;
        var crack=_mc3H(px*5+1,py*7+3)>0.82?-22:0;
        var v=125+n+crack|0;
        return[v,v,v];
    });
    /* Oak log side — vertical wood-grain brown */
    var tWo=_mc3Tex(function(px,py){
        var n=(_mc3H(px*41+py,py*13+px)-0.5)*10;
        /* Bark rings: outer edge columns darker */
        var edge=(px<2||px>13)?-20:0;
        var grain=Math.floor(Math.sin(px*1.6)*8);
        return[127+grain+edge+n|0, 85+grain+edge+(n*0.7)|0, 51+grain*0.4+edge+(n*0.4)|0];
    });
    /* Oak leaves [37,73,19] — slightly varying greens */
    var tLe=_mc3Tex(function(px,py){
        var n=(_mc3H(px*43+py*3,py*31+px*2)-0.5)*14;
        return[37+(n*0.6)|0,73+n|0,19+(n*0.5)|0];
    });
    /* Water [44,131,233] with subtle wave pattern */
    var tWa=_mc3Tex(function(px,py){
        var n=(_mc3H(px*7+py*3,py*11+px)-0.5)*12;
        var wave=Math.floor(Math.sin(px*0.9+py*0.6)*8);
        return[44+wave+(n*0.5)|0,131+wave*0.4+n|0,233+wave*0.2|0];
    });
    /* Sand [219,206,162] */
    var tSa=_mc3Tex(function(px,py){
        var n=(_mc3H(px*23+py*5,py*17+px*3)-0.5)*16;
        return[219+n|0,206+(n*0.9)|0,162+(n*0.7)|0];
    });
    /* Snow [248,252,255] — near-white with faint blue tint */
    var tSn=_mc3Tex(function(px,py){
        var n=(_mc3H(px*11+py*2,py*7+px*3)-0.5)*8;
        return[248+n|0,252+n|0,255];
    });
    /* Gravel [136,126,126] — speckled mix of light and dark pebble pixels */
    var tGv=_mc3Tex(function(px,py){
        var h=_mc3H(px*61+py*3,py*47+px*7);
        var v=h>0.75?190:h<0.15?72:128; var n=(_mc3H(px*13,py*19)-0.5)*12;
        return[v+(n|0)-5, v+(n|0)-10, v+(n|0)-12];
    });

    /* Single material per block type — one draw call each, massively better FPS.
       Grass uses the side texture (green-brown gradient) which reads well from all angles. */
    function mat1(tex,opts){
        var m=new THREE.MeshLambertMaterial({map:tex});
        if(opts)for(var k in opts)m[k]=opts[k];
        return m;
    }
    var MAT={
        grass:  mat1(tGT),
        dirt:   mat1(tD),
        stone:  mat1(tSt),
        wood:   mat1(tWo),
        leaves: mat1(tLe,{transparent:true,opacity:0.9,alphaTest:0.1}),
        water:  mat1(tWa,{transparent:true,opacity:0.82}),
        sand:   mat1(tSa),
        snow:   mat1(tSn),
        gravel: mat1(tGv)
    };

    /* Superflat "Skript Test World" -- stone(y=0-2) / dirt(y=3) / grass(y=4) */
    var WS=40, SURF=4;
    var hmap=[];
    for(var iz=0;iz<WS;iz++){hmap[iz]=[];for(var ix=0;ix<WS;ix++)hmap[iz][ix]=SURF;}

    /* No trees on a superflat world */
    var trees=[];


    /* Block counts: 5 layers (grass+dirt+3 stone) * WS*WS cells + structures + headroom */
    var flatCells=WS*WS;
    var cnt={grass:flatCells,dirt:flatCells,stone:flatCells*3+100,sand:0,snow:0,gravel:0,
             water:0,wood:20,leaves:0};


    /* InstancedMesh factory. Padding is generous (+300) beyond the terrain-generated count
       so the player can break and place a good number of extra blocks during a session
       without running out of instance capacity. */
    var geo3=new THREE.BoxGeometry(1,1,1);
    function mkIM(mat,n,type){
        var cap=Math.max(8,n+300);
        var m=new THREE.InstancedMesh(geo3,mat,cap);
        m.count=0; m._cap=cap; m._skType=type; m._skBlocks=[]; scene.add(m); return m;
    }
    var IM={
        grass:mkIM(MAT.grass,cnt.grass,'grass'),     dirt:mkIM(MAT.dirt,cnt.dirt,'dirt'),
        stone:mkIM(MAT.stone,cnt.stone,'stone'),     sand:mkIM(MAT.sand,cnt.sand,'sand'),
        gravel:mkIM(MAT.gravel,cnt.gravel+50,'gravel'), snow:mkIM(MAT.snow,cnt.snow,'snow'),
        water:mkIM(MAT.water,cnt.water+100,'water'), wood:mkIM(MAT.wood,cnt.wood,'wood'),
        leaves:mkIM(MAT.leaves,cnt.leaves,'leaves')
    };

    /* Live block registry — maps "x,y,z" -> {im,idx,type} for every block currently
       standing in the world (terrain-generated AND player-placed). Powers break/place
       raycasting: it's how a ray hit on an InstancedMesh instance gets resolved back to
       a block position/type so the matching "on break"/"on place" Skript event can fire. */
    var blockMap={};

    var dummy3=new THREE.Object3D();
    function place(im,bx,by,bz){
        if(!im||im.count>=im._cap)return -1;
        dummy3.position.set(bx+0.5,by+0.5,bz+0.5);
        dummy3.scale.set(1,1,1);
        dummy3.updateMatrix();
        var idx=im.count++;
        im.setMatrixAt(idx,dummy3.matrix);
        var key=bx+','+by+','+bz;
        im._skBlocks[idx]={x:bx,y:by,z:bz,type:im._skType,key:key,broken:false};
        blockMap[key]={im:im,idx:idx,type:im._skType};
        return idx;
    }
    /* Hides a placed instance (Three's InstancedMesh has no cheap "remove" — collapsing its
       scale to 0 and parking it far away is the standard workaround) and drops it from the
       registry so future raycasts and lookups treat that cell as empty. */
    function removeBlockAt(bx,by,bz){
        var key=bx+','+by+','+bz;
        var rec=blockMap[key];
        if(!rec) return null;
        dummy3.position.set(0,-1000,0);
        dummy3.scale.set(0,0,0);
        dummy3.updateMatrix();
        rec.im.setMatrixAt(rec.idx,dummy3.matrix);
        rec.im.instanceMatrix.needsUpdate=true;
        if(rec.im._skBlocks[rec.idx]) rec.im._skBlocks[rec.idx].broken=true;
        delete blockMap[key];
        return rec.type;
    }

    /* ── Fill superflat terrain ──────────────────────────────────────────────── */
    for(var iz3=0;iz3<WS;iz3++) for(var ix3=0;ix3<WS;ix3++){
        place(IM.grass, ix3, SURF,   iz3);          /* surface grass */
        place(IM.dirt,  ix3, SURF-1, iz3);          /* dirt layer    */
        place(IM.stone, ix3, SURF-2, iz3);          /* stone y=2     */
        place(IM.stone, ix3, SURF-3, iz3);          /* stone y=1     */
        place(IM.stone, ix3, SURF-4, iz3);          /* stone y=0     */
    }

    /* ── Test structures near spawn ──────────────────────────────────────────
       Spawn centre: (WS/2, WS/2) = (20, 20).
       "Stage" platform: 5×5 stone slab at y=SURF, z=14..18, x=17..21
       (3 blocks north of spawn so it's immediately visible when you look ahead).
       Four oak wood pillars at platform corners, 3 blocks tall (y=SURF+1..SURF+3).
       ─────────────────────────────────────────────────────────────────────── */
    /* Platform — replace surface grass with stone */
    for(var pz=14;pz<=18;pz++) for(var px=17;px<=21;px++){
        removeBlockAt(px,SURF,pz);
        place(IM.stone,px,SURF,pz);
    }
    /* Corner pillars */
    var corners=[[17,14],[21,14],[17,18],[21,18]];
    for(var ci3=0;ci3<corners.length;ci3++){
        var cpx=corners[ci3][0], cpz=corners[ci3][1];
        for(var py3=SURF+1;py3<=SURF+3;py3++) place(IM.wood,cpx,py3,cpz);
    }

    /* Flush instance matrices */
    var imkeys=['grass','dirt','stone','sand','gravel','snow','water','wood','leaves'];
    imkeys.forEach(function(k){IM[k].instanceMatrix.needsUpdate=true;});

    /* Player spawn: stand on the grass, look slightly down toward the platform */
    var spx=WS/2+0.5, spz=WS/2+0.5;
    var pl={x:spx, y:SURF+1.8, z:spz, velY:0, yaw:0.0, pitch:-0.18};
    camera.position.set(pl.x,pl.y,pl.z);
    camera.rotation.y=pl.yaw; camera.rotation.x=pl.pitch;

    /* ── Controls ───────────────────────────────────────────── */
    var locked3d=false, kd3={};

    function onPLC3(){
        locked3d=document.pointerLockElement===canvas;
        worldEl.classList.toggle('mlp-mc3d-locked',locked3d);
    }
    document.addEventListener('pointerlockchange',onPLC3);

    function onMM3(e){
        if(!locked3d)return;
        pl.yaw  -=e.movementX*0.002;
        pl.pitch =Math.max(-1.48,Math.min(1.48,pl.pitch-e.movementY*0.002));
        camera.rotation.y=pl.yaw; camera.rotation.x=pl.pitch;
    }
    document.addEventListener('mousemove',onMM3);

    function onKD3(e){
        if(!_skMcViewOpen)return;
        kd3[e.code]=true;
        if(locked3d&&!_skMcViewInvOpen&&
           (e.code==='Space'||e.code==='KeyW'||e.code==='KeyA'||e.code==='KeyS'||e.code==='KeyD'))
            e.preventDefault();
    }
    function onKU3(e){kd3[e.code]=false;}
    document.addEventListener('keydown',onKD3);
    document.addEventListener('keyup',onKU3);

    /* Click canvas = request pointer lock */
    canvas.addEventListener('click',function(){
        if(!_skMcViewOpen)return;
        var ci=$sk('mlp-sk-mcview-chatinput');
        if(ci&&document.activeElement===ci)return;
        if(!locked3d&&!_skMcViewInvOpen) canvas.requestPointerLock();
    });
    /* Chat input focus = release pointer lock */
    var ci2=$sk('mlp-sk-mcview-chatinput');
    if(ci2) ci2.addEventListener('focus',function(){if(locked3d)document.exitPointerLock();});

    /* ── Block break / place ────────────────────────────────────────────────────
       Left click mines whatever block is under the crosshair; right click places the
       currently held item's block against the targeted face — same as real Minecraft.
       Both are wired through the Skript "on break"/"on place" events above so a script
       author's code actually runs (and can "cancel event" to block the action) the
       moment the player interacts with the world. */
    var raycaster3=new THREE.Raycaster();
    raycaster3.far=6; /* block reach distance, like survival-mode Minecraft */
    var IM_MESHES=imkeys.map(function(k){return IM[k];});
    var _mc3JV=null; /* scratch vector, allocated lazily once THREE is confirmed loaded */

    /* Casts a ray from the camera's centre (crosshair) and returns the nearest live
       (non-broken) block hit, or null. Also derives the adjacent placement cell from
       which face of the block was struck. */
    function _sk3Pick(){
        if(!_mc3JV) _mc3JV=new THREE.Vector3();
        camera.getWorldDirection(_mc3JV);
        raycaster3.set(camera.position,_mc3JV);
        var hits=raycaster3.intersectObjects(IM_MESHES);
        for(var i=0;i<hits.length;i++){
            var h=hits[i], im=h.object, rec=im._skBlocks[h.instanceId];
            if(!rec||rec.broken) continue;
            var center=new THREE.Vector3(rec.x+0.5,rec.y+0.5,rec.z+0.5);
            var dx=h.point.x-center.x, dy=h.point.y-center.y, dz=h.point.z-center.z;
            var ax=Math.abs(dx), ay=Math.abs(dy), az=Math.abs(dz);
            var px=rec.x, py=rec.y, pz=rec.z;
            if(ax>=ay&&ax>=az) px+=dx>0?1:-1;
            else if(ay>=ax&&ay>=az) py+=dy>0?1:-1;
            else pz+=dz>0?1:-1;
            return {x:rec.x,y:rec.y,z:rec.z,type:rec.type,placeX:px,placeY:py,placeZ:pz};
        }
        return null;
    }

    /* Maps a held inventory item's id to one of our nine world block types, so
       right-clicking with (say) an "oak_log" in hand places a wood block. Items that
       don't correspond to a placeable world block simply do nothing on right click
       (the arm still swings, matching real Minecraft's "use item" feedback). */
    var HELD_ITEM_TO_BLOCK={
        grass_block:'grass', grass:'grass',
        dirt:'dirt', coarse_dirt:'dirt', farmland:'dirt', rooted_dirt:'dirt',
        stone:'stone', cobblestone:'stone', stone_bricks:'stone', andesite:'stone', granite:'stone', diorite:'stone',
        sand:'sand', red_sand:'sand',
        snow_block:'snow', snow:'snow',
        gravel:'gravel',
        oak_log:'wood', oak_wood:'wood', oak_planks:'wood', log:'wood', wood:'wood', stripped_oak_log:'wood',
        oak_leaves:'leaves', leaves:'leaves', jungle_leaves:'leaves', birch_leaves:'leaves'
    };
    /* Reverse mapping (block type -> a representative item id) so the console/hotbar
       can show and give a sensible item name for whatever was just mined. */
    var BLOCK_TO_ITEM={
        grass:{item:'dirt',name:'Dirt'}, dirt:{item:'dirt',name:'Dirt'},
        stone:{item:'cobblestone',name:'Cobblestone'}, sand:{item:'sand',name:'Sand'},
        snow:{item:'snow_block',name:'Snow Block'}, gravel:{item:'gravel',name:'Gravel'},
        wood:{item:'oak_log',name:'Oak Log'}, leaves:{item:'oak_leaves',name:'Oak Leaves'},
        water:null /* water isn't collectible without a bucket -- keep the demo simple */
    };

    /* Adds one item to the session inventory (stacking onto a matching slot up to 64,
       otherwise appending a new slot), then re-renders the hotbar -- mirrors how the
       `give` effect already works elsewhere in this file. */
    function _sk3GiveItem(item,name){
        for(var s=0;s<_skSessionInv.length;s++){
            var it=_skSessionInv[s];
            if(it&&it.item===item&&it.count<64){ it.count++; _skRenderMcView(); return; }
        }
        _skSessionInv.push({item:item,name:name,count:1});
        _skRenderMcView();
    }
    /* Removes one item from the currently-selected hotbar slot (consumed on place),
       clearing the slot entirely once its stack reaches zero. */
    function _sk3ConsumeHeldItem(){
        var it=_skSessionInv[_skMcViewSelected];
        if(!it) return;
        it.count--;
        if(it.count<=0) _skSessionInv[_skMcViewSelected]=null;
        _skRenderMcView();
    }

    /* Left click: mine the targeted block. Fires the matching "on break" Skript event
       (if any); a "cancel event" inside it stops the block from actually breaking. */
    function _sk3Break(){
        var hit=_sk3Pick();
        _skMcViewAnimateArm('left');
        if(!hit) return;
        var itemInfo=BLOCK_TO_ITEM[hit.type];
        var res=_skHandleBlockAction('break',hit.type,itemInfo?itemInfo.name:hit.type);
        if(res.cancelled) return;
        removeBlockAt(hit.x,hit.y,hit.z);
        if(itemInfo) _sk3GiveItem(itemInfo.item,itemInfo.name);
    }
    /* Right click: place whatever block the held item maps to, against the targeted
       face. Fires the matching "on place" Skript event; "cancel event" stops the
       placement and leaves the held item un-consumed. */
    function _sk3Place(){
        var hit=_sk3Pick();
        _skMcViewAnimateArm('right');
        if(!hit) return;
        var held=_skMcViewHeldItem();
        if(!held) return;
        var blockType=HELD_ITEM_TO_BLOCK[String(held.item||'').toLowerCase()];
        if(!blockType) return; /* held item isn't a placeable world block */
        var key=hit.placeX+','+hit.placeY+','+hit.placeZ;
        if(blockMap[key]) return; /* something already occupies that cell */
        var res=_skHandleBlockAction('place',blockType,_skStripMcCodes(held.name)||blockType);
        if(res.cancelled) return;
        if(place(IM[blockType],hit.placeX,hit.placeY,hit.placeZ)>=0){
            IM[blockType].instanceMatrix.needsUpdate=true;
            _sk3ConsumeHeldItem();
        }
    }

    /* Break/place only engage while the pointer is locked into the 3D view (i.e. the
       player is actually "in" the world, not clicking UI chrome) and the inventory
       screen isn't covering the viewport. Guarded so re-opening the panel across
       multiple sessions (each of which re-runs this init function) never stacks
       duplicate listeners onto the same persistent <canvas> element. */
    if(!canvas._skBreakPlaceWired){
        canvas._skBreakPlaceWired=true;
        canvas.addEventListener('mousedown',function(e){
            if(!locked3d||_skMcViewInvOpen) return;
            if(e.button===0) _sk3Break();
            else if(e.button===2) _sk3Place();
        });
        canvas.addEventListener('contextmenu',function(e){ e.preventDefault(); });
    }

    /* ── Physics helpers ────────────────────────────────────── */
    function groundH3(x,z){
        var xi=Math.floor(x),zi=Math.floor(z);
        if(xi<0||xi>=WS||zi<0||zi>=WS) return 0;
        return SURF; /* superflat — all cells same height */
    }
    function oob3(x,z){return x<0.6||x>=WS-0.6||z<0.6||z>=WS-0.6;}

    /* ── Render loop ────────────────────────────────────────── */
    var lastT3=performance.now(), rafId3;
    function animate3(t){
        rafId3=requestAnimationFrame(animate3);
        var dt=Math.min((t-lastT3)/1000,0.05); lastT3=t;

        if(locked3d&&!_skMcViewInvOpen){
            var SPEED=5,fwd=0,str=0;
            if(kd3['KeyW']||kd3['ArrowUp'])    fwd= 1;
            if(kd3['KeyS']||kd3['ArrowDown'])  fwd=-1;
            if(kd3['KeyA']||kd3['ArrowLeft'])  str=-1;
            if(kd3['KeyD']||kd3['ArrowRight']) str= 1;

            if(fwd||str){
                var sy=Math.sin(pl.yaw), cy=Math.cos(pl.yaw);
                var dx=(-sy*fwd+cy*str)*SPEED*dt;
                var dz=(-cy*fwd-sy*str)*SPEED*dt;
                /* Axis-separated movement with 1-block step-up */
                var nx=pl.x+dx;
                if(!oob3(nx,pl.z)&&groundH3(nx,pl.z)<=groundH3(pl.x,pl.z)+1) pl.x=nx;
                var nz=pl.z+dz;
                if(!oob3(pl.x,nz)&&groundH3(pl.x,nz)<=groundH3(pl.x,pl.z)+1) pl.z=nz;
            }

            /* Jump */
            if(kd3['Space']&&pl.velY===0) pl.velY=8;
        }

        /* Gravity + floor snap */
        pl.velY+=-22*dt;
        pl.y    +=pl.velY*dt;
        var fl=groundH3(pl.x,pl.z)+1.8;
        if(pl.y<=fl){pl.y=fl; pl.velY=0;}

        camera.position.set(pl.x,pl.y,pl.z);
        renderer.render(scene,camera);
    }
    rafId3=requestAnimationFrame(animate3);

    /* ── Resize observer ────────────────────────────────────── */
    var ro3=(typeof ResizeObserver!=='undefined')
        ? new ResizeObserver(function(){
            if(!_skMcWorld)return;
            var w=worldEl.clientWidth,h=worldEl.clientHeight;
            if(!w||!h)return;
            renderer.setSize(w,h);
            camera.aspect=w/h;
            camera.updateProjectionMatrix();
          })
        : null;
    if(ro3) ro3.observe(worldEl);

    /* ── Store session ──────────────────────────────────────── */
    _skMcWorld={
        dispose:function(){
            cancelAnimationFrame(rafId3);
            if(document.pointerLockElement===canvas) document.exitPointerLock();
            document.removeEventListener('pointerlockchange',onPLC3);
            document.removeEventListener('mousemove',onMM3);
            document.removeEventListener('keydown',onKD3);
            document.removeEventListener('keyup',onKU3);
            if(ro3) ro3.disconnect();
            renderer.dispose();
            worldEl.classList.remove('mlp-mc3d-active','mlp-mc3d-locked');
            _skMcWorld=null;
        }
    };
}

function _skDisposeMcWorld(){
    if(_skMcWorld) _skMcWorld.dispose();
}

/* ── Creeper SK Editor: shortcode launch entry point ─────────────────────────
   Exposed on window so the [sk_editor] button can call it from inline onclick.
   Creates (or re-uses) a default project in localStorage, then opens the editor. */
window.cskOpenEditor = function() {
    var DEFAULT_ID = 'csk-default';

    /* Load previously saved project from the dedicated key (immune to
       mlp_projects overwrites by the main plugin), or create a fresh one. */
    var saved = _cskLoadDedicated();
    if (!saved) {
        saved = {
            id:      DEFAULT_ID,
            name:    'My Script',
            type:    'skript',
            created: Date.now(),
            files:   { 'code.sk': '# code.sk\n' }
        };
    }

    /* Always (re-)inject the project into mlp_projects so the editor can find
       it even if the main plugin wiped the shared key since the last save. */
    var projects = getProjects().filter(function(p){ return p && p.id !== DEFAULT_ID; });
    projects.unshift(saved);
    saveProjects(projects);

    /* openSkriptEditor is window-global and defined earlier in this closure */
    if (typeof window.openSkriptEditor === 'function') {
        window.openSkriptEditor(DEFAULT_ID);
    }
};

})();
</script>
        <?php
    }
}

Creeper_SK_Editor::init();
