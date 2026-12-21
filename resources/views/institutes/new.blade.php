@extends('layouts.main')

@section('style')
<style>
/* -------------------------------------------------------------
   IDCM Institute Detail Page - Scoped Components
   Tokens, typography, section titles, and buttons inherit
   directly from assets/frontend/css/eduhive.css
-------------------------------------------------------------- */
.eduhive-btn--primary {
  background-color: var(--eduhive-secondary);
  box-shadow: 0 8px 20px rgba(239, 128, 46, .24);
}
.eduhive-btn--primary::after {
  background-color: var(--eduhive-base);
}
.eduhive-btn--primary:hover {
  color: #fff !important;
}

/* Floating Enquire Tab & Action Rail */
.idcm-enquire-tab {
  position: fixed;
  top: 50%;
  right: 0;
  transform: translateY(-50%);
  z-index: 999;
  background: var(--eduhive-base);
  color: #fff !important;
  writing-mode: vertical-rl;
  padding: 18px 10px;
  font-weight: 800;
  font-size: 13.5px;
  letter-spacing: .06em;
  border-radius: 8px 0 0 8px;
  box-shadow: -4px 0 20px rgba(0,0,0,.22);
  text-transform: uppercase;
  text-decoration: none;
  transition: background .3s ease;
}
.idcm-enquire-tab:hover {
  background: var(--eduhive-secondary);
  color: #fff !important;
}
@media (max-width: 767px) {
  .idcm-enquire-tab {
    display: none;
  }
}

.idcm-fab-rail {
  position: fixed;
  left: 0;
  top: 50%;
  transform: translateY(-50%);
  z-index: 999;
  display: flex;
  flex-direction: column;
  gap: 10px;
}
.idcm-fab {
  width: 46px;
  height: 46px;
  border-radius: 0 10px 10px 0;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 4px 6px 18px rgba(0,0,0,.2);
  transition: transform .25s ease, background .25s ease;
  text-decoration: none;
}
.idcm-fab svg {
  width: 22px;
  height: 22px;
  fill: #fff;
}
.idcm-fab--doc { background: var(--eduhive-base); }
.idcm-fab--wa { background: #25D366; }
.idcm-fab--call { background: var(--eduhive-secondary); }
.idcm-fab:hover {
  transform: scale(1.08) translateX(3px);
}
@media (max-width: 767px) {
  .idcm-fab-rail {
    top: auto;
    bottom: 0;
    left: 0;
    right: 0;
    transform: none;
    flex-direction: row;
    gap: 0;
  }
  .idcm-fab {
    flex: 1;
    border-radius: 0;
    height: 52px;
  }
}

/* HERO SECTION */
.idcm-hero {
  position: relative;
  overflow: hidden;
  color: #fff;
  background: linear-gradient(115deg, rgba(40,59,143,.97) 0%, rgba(31,47,115,.96) 55%, rgba(27,42,102,.96) 100%),
              radial-gradient(circle at 88% 12%, rgba(239,128,46,.28), transparent 42%), #1b2a66;
}
.idcm-hero__skyline {
  position: absolute;
  left: 0;
  right: 0;
  bottom: 0;
  width: 100%;
  height: auto;
  opacity: .25;
  pointer-events: none;
}
.idcm-hero__wrap {
  position: relative;
  z-index: 2;
  display: grid;
  grid-template-columns: 1.2fr .8fr;
  gap: 46px;
  align-items: start;
  padding: 56px 0 72px;
}
@media (max-width: 991px) {
  .idcm-hero__wrap {
    grid-template-columns: 1fr;
    gap: 36px;
    padding: 40px 0 54px;
  }
}
.idcm-hero__pill {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(255,255,255,.12);
  border: 1px solid rgba(255,255,255,.28);
  padding: 7px 18px;
  border-radius: 40px;
  font-size: 13.5px;
  font-weight: 700;
  margin-bottom: 18px;
  color: #fff;
}
.idcm-hero__pill svg {
  width: 16px;
  height: 16px;
  fill: var(--eduhive-secondary);
}
.idcm-hero h1 {
  color: #fff;
  font-size: 42px;
  font-weight: 800;
  line-height: 1.15;
  letter-spacing: -.025em;
  margin: 0 0 16px;
}
@media (max-width: 767px) {
  .idcm-hero h1 {
    font-size: 30px;
  }
}
.idcm-hero__sub {
  font-size: 16.5px;
  font-weight: 500;
  color: rgba(255,255,255,.92);
  line-height: 1.65;
  margin: 0 0 22px;
  max-width: 630px;
}
.idcm-hero__addr {
  display: flex;
  gap: 12px;
  align-items: flex-start;
  font-size: 14.5px;
  color: rgba(255,255,255,.92);
  max-width: 580px;
  margin: 0 0 22px;
  background: rgba(255,255,255,.08);
  padding: 12px 16px;
  border-radius: 12px;
  border-left: 3px solid var(--eduhive-secondary);
}
.idcm-hero__addr svg {
  flex-shrink: 0;
  width: 22px;
  height: 22px;
  fill: var(--eduhive-secondary);
  margin-top: 2px;
}
.idcm-hero__addr b {
  color: #fff;
  display: block;
  font-size: 12.5px;
  text-transform: uppercase;
  letter-spacing: .06em;
  margin-bottom: 2px;
}
.idcm-hero__highlights {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  margin: 0 0 26px;
  max-width: 640px;
}
.idcm-hero__chip {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  background: rgba(255,255,255,.1);
  border: 1px solid rgba(255,255,255,.24);
  color: #fff;
  font-size: 13px;
  font-weight: 600;
  padding: 7px 15px;
  border-radius: 40px;
}
.idcm-hero__chip--hl {
  background: var(--eduhive-secondary);
  border-color: var(--eduhive-secondary);
}
.idcm-hero__chip svg {
  width: 14px;
  height: 14px;
  fill: currentColor;
}
.idcm-hero__partners {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
  margin-top: 10px;
}
.idcm-hero__partners span {
  font-size: 12.5px;
  color: rgba(255,255,255,.75);
  text-transform: uppercase;
  letter-spacing: .06em;
  font-weight: 700;
}
.pbadge-img {
  background: #fff;
  border-radius: 8px;
  padding: 6px 12px;
  height: 40px;
  object-fit: contain;
}

/* LEAD CARD */
.idcm-lead-card {
  background: #fff;
  border-radius: 18px;
  padding: 30px 26px;
  box-shadow: 0 30px 70px rgba(0,0,0,.32);
}
.idcm-lead-card__eyebrow {
  text-align: center;
  color: var(--eduhive-secondary);
  font-weight: 700;
  font-size: 14px;
  text-transform: uppercase;
  letter-spacing: .06em;
  margin: 0 0 4px;
}
.idcm-lead-card h2 {
  text-align: center;
  color: var(--eduhive-base);
  font-size: 24px;
  font-weight: 800;
  margin: 0 0 10px;
  line-height: 1.25;
}
.idcm-lead-card__note {
  text-align: center;
  color: var(--eduhive-text);
  font-size: 13.5px;
  font-weight: 500;
  margin: 0 0 20px;
  line-height: 1.5;
}
.idcm-lead-card input[type="text"],
.idcm-lead-card input[type="email"],
.idcm-lead-card input[type="tel"],
.idcm-lead-card input[type="number"] {
  width: 100%;
  padding: 12px 14px;
  border: 1px solid var(--eduhive-border-color);
  border-radius: 9px;
  font-family: inherit;
  font-size: 14px;
  color: var(--eduhive-black);
  margin-bottom: 12px;
  background: #fff;
  transition: border-color .3s;
}
.idcm-lead-card input:focus {
  outline: none;
  border-color: var(--eduhive-base);
  box-shadow: 0 0 0 3px rgba(40,59,143,.12);
}
.idcm-lead-card .consent {
  display: flex;
  gap: 9px;
  align-items: flex-start;
  font-size: 12px;
  color: var(--eduhive-text);
  line-height: 1.45;
  margin-bottom: 10px;
}
.idcm-lead-card .consent input {
  width: auto;
  margin: 3px 0 0;
  accent-color: var(--eduhive-base);
}
.idcm-lead-card .eduhive-btn {
  width: 100%;
  margin-top: 8px;
}
.idcm-lead-card small {
  display: block;
  text-align: center;
  color: var(--eduhive-text);
  font-size: 11.5px;
  margin-top: 12px;
}

/* USP BAR */
.idcm-usp-bar {
  background: var(--eduhive-white2);
  border-bottom: 1px solid var(--eduhive-border-color);
}
.idcm-usp-bar__grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 1px;
}
@media (max-width: 991px) {
  .idcm-usp-bar__grid {
    grid-template-columns: repeat(2, 1fr);
  }
}
@media (max-width: 575px) {
  .idcm-usp-bar__grid {
    grid-template-columns: 1fr;
  }
}
.idcm-usp-item {
  padding: 22px 20px;
  display: flex;
  align-items: center;
  gap: 14px;
  background: var(--eduhive-white2);
}
.idcm-usp-item__icon {
  width: 48px;
  height: 48px;
  border-radius: 12px;
  flex-shrink: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(var(--eduhive-base-rgb), .1);
}
.idcm-usp-item__icon svg {
  width: 24px;
  height: 24px;
  fill: var(--eduhive-base);
}
.idcm-usp-item__t {
  font-weight: 800;
  color: var(--eduhive-black);
  font-size: 15px;
  line-height: 1.3;
}
.idcm-usp-item__s {
  font-size: 13px;
  color: var(--eduhive-text);
  line-height: 1.3;
}

/* ABOUT SECTION */
.idcm-about {
  background: #fff;
}
.idcm-about__grid {
  display: grid;
  grid-template-columns: 1fr 1.05fr;
  gap: 44px;
  align-items: start;
}
@media (max-width: 860px) {
  .idcm-about__grid {
    grid-template-columns: 1fr;
    gap: 32px;
  }
}
.idcm-about__img {
  border-radius: 18px;
  overflow: hidden;
  min-height: 320px;
  display: flex;
  align-items: flex-end;
  padding: 22px;
  color: #fff;
  font-weight: 700;
  background-size: cover;
  background-position: center;
}
.idcm-about__img span {
  background: rgba(0,0,0,.4);
  padding: 6px 14px;
  border-radius: 8px;
  font-size: 13px;
}
.idcm-about__quote {
  background: #fff;
  border: 1px solid var(--eduhive-border-color);
  border-radius: 16px;
  padding: 22px;
  margin-top: 18px;
  box-shadow: 0 10px 30px rgba(30,21,75,.06);
}
.idcm-about__qhead {
  display: flex;
  gap: 12px;
  align-items: center;
  margin-bottom: 12px;
}
.idcm-about__avatar {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  background: var(--eduhive-base);
  color: #fff;
  font-weight: 800;
  font-size: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.idcm-about__qhead b {
  display: block;
  font-size: 15px;
  color: var(--eduhive-black);
}
.idcm-about__qhead span {
  font-size: 13px;
  color: var(--eduhive-text);
}
.idcm-about__quote p {
  margin: 0;
  font-size: 14px;
  font-style: italic;
  color: var(--eduhive-text);
  line-height: 1.6;
  border-left: 3px solid var(--eduhive-secondary);
  padding-left: 14px;
}
.idcm-about__eyebrow {
  font-size: 12px;
  font-weight: 800;
  letter-spacing: .08em;
  text-transform: uppercase;
  color: var(--eduhive-text);
  background: var(--eduhive-white2);
  display: inline-block;
  padding: 5px 12px;
  border-radius: 6px;
  margin-bottom: 14px;
}
.idcm-about h2 {
  font-size: 32px;
  line-height: 1.25;
  margin: 0 0 16px;
  color: var(--eduhive-black);
}
.idcm-about h2 span {
  color: var(--eduhive-base);
}
.idcm-about__facts {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
  margin: 24px 0;
}
@media (max-width: 480px) {
  .idcm-about__facts {
    grid-template-columns: 1fr;
  }
}
.idcm-about__fact {
  display: flex;
  gap: 11px;
  align-items: center;
  background: #fff;
  border: 1px solid var(--eduhive-border-color);
  border-radius: 12px;
  padding: 13px 15px;
  font-size: 14px;
  color: var(--eduhive-black);
  font-weight: 700;
}
.idcm-about__fact svg {
  width: 20px;
  height: 20px;
  fill: var(--eduhive-secondary);
  flex-shrink: 0;
}
.idcm-about__more {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-weight: 700;
  color: var(--eduhive-base);
  font-size: 15px;
  text-decoration: none;
}
.idcm-about__more:hover {
  gap: 12px;
  color: var(--eduhive-secondary);
}

/* CONTACT & LOCATION */
.idcm-contact {
  background: var(--eduhive-white2);
}
.idcm-contact__grid {
  display: grid;
  grid-template-columns: .9fr 1.1fr;
  gap: 28px;
  align-items: stretch;
}
@media (max-width: 767px) {
  .idcm-contact__grid {
    grid-template-columns: 1fr;
  }
}
.idcm-contact__card {
  background: rgba(var(--eduhive-base-rgb), .06);
  border-radius: 18px;
  padding: 30px;
}
.idcm-contact__row {
  display: flex;
  gap: 14px;
  align-items: flex-start;
  margin-bottom: 22px;
}
.idcm-contact__row .ic {
  width: 42px;
  height: 42px;
  border-radius: 12px;
  background: var(--eduhive-base);
  flex-shrink: 0;
  display: flex;
  align-items: center;
  justify-content: center;
}
.idcm-contact__row .ic svg {
  width: 20px;
  height: 20px;
  fill: #fff;
}
.idcm-contact__row h4 {
  margin: 0 0 3px;
  font-size: 15px;
  color: var(--eduhive-black);
}
.idcm-contact__row p {
  margin: 0;
  font-size: 14.5px;
  color: var(--eduhive-text);
  font-weight: 600;
}
.idcm-contact__pills {
  display: grid;
  gap: 12px;
  margin-top: 10px;
}
.idcm-contact__pill {
  display: flex;
  gap: 12px;
  align-items: center;
  background: #fff;
  border-radius: 12px;
  padding: 13px 16px;
  font-size: 13.5px;
  font-weight: 600;
  color: var(--eduhive-black);
}
.idcm-contact__pill svg {
  width: 18px;
  height: 18px;
  fill: var(--eduhive-base);
  flex-shrink: 0;
}
.idcm-contact__map {
  border-radius: 18px;
  overflow: hidden;
  min-height: 340px;
  position: relative;
  background: linear-gradient(135deg, rgba(var(--eduhive-base-rgb), .92), rgba(var(--eduhive-secondary-rgb), .88));
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 30px;
  color: #fff;
}
.idcm-contact__map iframe {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  border: 0;
  opacity: .4;
  pointer-events: none;
}
.idcm-contact__map-inner {
  position: relative;
  z-index: 2;
  background: rgba(32, 16, 75, .75);
  backdrop-filter: blur(4px);
  padding: 24px;
  border-radius: 16px;
  max-width: 440px;
}

/* HOW TO REACH US */
.idcm-reach {
  background: #fff;
}
.idcm-reach__grid {
  display: grid;
  grid-template-columns: .9fr 1.1fr;
  gap: 28px;
  align-items: stretch;
}
@media (max-width: 860px) {
  .idcm-reach__grid {
    grid-template-columns: 1fr;
  }
}
.idcm-reach__origins {
  border: 1px solid var(--eduhive-border-color);
  border-radius: 18px;
  padding: 26px;
}
.idcm-reach__origins h4 {
  margin: 0 0 14px;
  font-size: 16px;
  color: var(--eduhive-black);
}
.idcm-reach__list {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}
.idcm-reach__opt {
  cursor: pointer;
  border: 1px solid var(--eduhive-border-color);
  background: #fff;
  color: var(--eduhive-black);
  font-family: inherit;
  font-size: 13.5px;
  font-weight: 700;
  padding: 9px 15px;
  border-radius: 40px;
  transition: all .25s ease;
}
.idcm-reach__opt:hover {
  border-color: var(--eduhive-base);
  color: var(--eduhive-base);
}
.idcm-reach__opt.on {
  background: var(--eduhive-base);
  border-color: var(--eduhive-base);
  color: #fff;
  box-shadow: 0 4px 14px rgba(40,59,143,.25);
}
.idcm-reach__custom {
  margin-top: 16px;
  display: flex;
  gap: 8px;
}
.idcm-reach__custom input {
  flex: 1;
  padding: 11px 14px;
  border: 1px solid var(--eduhive-border-color);
  border-radius: 10px;
  font-family: inherit;
  font-size: 13.5px;
  color: var(--eduhive-black);
}
.idcm-reach__custom input:focus {
  outline: none;
  border-color: var(--eduhive-base);
}
.idcm-reach__custom .eduhive-btn {
  padding: 11px 18px;
  font-size: 13.5px;
}
.idcm-reach__facts {
  margin-top: 20px;
  display: grid;
  gap: 12px;
  padding-top: 18px;
  border-top: 1px solid var(--eduhive-border-color);
}
.idcm-reach__fact {
  display: flex;
  gap: 11px;
  align-items: flex-start;
  font-size: 13.5px;
  color: var(--eduhive-text);
}
.idcm-reach__fact svg {
  width: 18px;
  height: 18px;
  fill: var(--eduhive-base);
  flex-shrink: 0;
  margin-top: 2px;
}
.idcm-reach__fact b {
  display: block;
  color: var(--eduhive-black);
}
.idcm-reach__panel {
  background: var(--eduhive-base);
  border-radius: 18px;
  padding: 30px;
  color: #fff;
  display: flex;
  flex-direction: column;
  box-shadow: 0 16px 40px rgba(40,59,143,.2);
}
.idcm-reach__to {
  font-size: 11.5px;
  letter-spacing: .08em;
  text-transform: uppercase;
  color: rgba(255,255,255,.65);
  margin: 0 0 6px;
}
.idcm-reach__from {
  font-size: 24px;
  font-weight: 800;
  color: #fff;
  margin: 0 0 4px;
}
.idcm-reach__dist {
  font-size: 14.5px;
  color: var(--eduhive-secondary);
  font-weight: 800;
  margin: 0 0 16px;
}
.idcm-reach__mode {
  display: flex;
  gap: 14px;
  align-items: flex-start;
  padding: 14px 0;
  border-top: 1px solid rgba(255,255,255,.14);
}
.idcm-reach__mode .mic {
  width: 40px;
  height: 40px;
  border-radius: 10px;
  background: rgba(255,255,255,.12);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}
.idcm-reach__mode .mic svg {
  width: 20px;
  height: 20px;
  fill: #fff;
}
.idcm-reach__mode h5 {
  margin: 0 0 4px;
  font-size: 15px;
  color: #fff;
  display: flex;
  justify-content: space-between;
  gap: 10px;
}
.idcm-reach__mode h5 em {
  font-style: normal;
  color: var(--eduhive-secondary);
  font-weight: 800;
  font-size: 13px;
  white-space: nowrap;
}
.idcm-reach__mode p {
  margin: 0;
  font-size: 13px;
  color: rgba(255,255,255,.85);
  line-height: 1.5;
}
.idcm-reach__btns {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
  margin-top: 22px;
}
.idcm-reach__btns .eduhive-btn {
  padding: 12px 20px;
  font-size: 14px;
}
.idcm-reach__disc {
  font-size: 12px;
  color: rgba(255,255,255,.6);
  line-height: 1.5;
  margin: 16px 0 0;
}

/* COURSES TABLE */
.idcm-courses {
  background: var(--eduhive-white2);
}
.chead {
  display: grid;
  grid-template-columns: 2.6fr 1fr 1fr 1.3fr;
  gap: 16px;
  padding: 0 20px 10px;
  font-size: 12.5px;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: .06em;
  color: var(--eduhive-text);
  border-bottom: 2px solid var(--eduhive-base);
  margin-bottom: 14px;
}
.ctable {
  display: grid;
  gap: 14px;
}
.crow {
  display: grid;
  grid-template-columns: 2.6fr 1fr 1fr 1.3fr;
  gap: 16px;
  align-items: center;
  background: #fff;
  border-radius: 14px;
  padding: 20px;
  box-shadow: 0 6px 24px rgba(30,21,75,.06);
  border-left: 5px solid var(--eduhive-base);
  transition: transform .25s ease, box-shadow .25s ease;
}
.crow:hover {
  transform: translateY(-2px);
  box-shadow: 0 10px 30px rgba(30,21,75,.1);
}
.crow--sec { border-left-color: var(--eduhive-secondary); }
.crow--pri { border-left-color: var(--eduhive-secondary); }
.cname {
  display: flex;
  gap: 14px;
  align-items: flex-start;
}
.cthumb {
  width: 54px;
  height: 54px;
  border-radius: 10px;
  background: var(--eduhive-base);
  color: #fff;
  font-weight: 800;
  font-size: 11px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  text-align: center;
  line-height: 1.15;
  padding: 4px;
}
.crow--sec .cthumb { background: var(--eduhive-secondary); }
.crow--pri .cthumb { background: var(--eduhive-secondary); }
.cname h3 {
  font-size: 16.5px;
  margin: 0 0 8px;
  color: var(--eduhive-black);
  line-height: 1.3;
}
.cname h3 a {
  color: inherit;
  text-decoration: none;
}
.cname h3 a:hover {
  color: var(--eduhive-base);
}
.chl {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
}
.chl span {
  font-size: 11.5px;
  font-weight: 700;
  color: var(--eduhive-black);
  background: rgba(var(--eduhive-base-rgb), .08);
  border-radius: 20px;
  padding: 4px 10px;
  display: inline-flex;
  align-items: center;
  gap: 6px;
}
.chl span::before {
  content: "";
  width: 5px;
  height: 5px;
  border-radius: 50%;
  background: var(--eduhive-secondary);
  flex-shrink: 0;
}
.ccell {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 14.5px;
  font-weight: 700;
  color: var(--eduhive-black);
}
.ccell svg {
  width: 17px;
  height: 17px;
  fill: var(--eduhive-secondary);
  flex-shrink: 0;
}
.ccell em {
  font-style: normal;
  font-size: 11px;
  text-transform: uppercase;
  letter-spacing: .05em;
  color: var(--eduhive-text);
  display: none;
}
.copts {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
}
.copts a {
  font-size: 13px;
  padding: 9px 14px;
  border-radius: 8px;
  font-weight: 700;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  text-decoration: none;
}
.copts .br {
  background: var(--eduhive-base);
  color: #fff;
}
.copts .br:hover {
  background: var(--eduhive-secondary);
}
.copts .km {
  border: 1.5px solid var(--eduhive-border-color);
  color: var(--eduhive-base);
}
.copts .km:hover {
  border-color: var(--eduhive-base);
  background: rgba(var(--eduhive-base-rgb), .05);
}
@media (max-width: 860px) {
  .chead { display: none; }
  .crow { grid-template-columns: 1fr; gap: 14px; }
  .ccell em { display: inline; margin-right: 4px; }
}

/* WHO CAN UPSKILL (MARQUEE) */
.idcm-who {
  background: #fff;
  overflow: hidden;
}
.pmarquee {
  position: relative;
  overflow: hidden;
  -webkit-mask-image: linear-gradient(90deg, transparent, #000 5%, #000 95%, transparent);
  mask-image: linear-gradient(90deg, transparent, #000 5%, #000 95%, transparent);
}
.pmarquee__track {
  display: flex;
  gap: 18px;
  width: max-content;
  animation: pscroll 36s linear infinite;
}
.pmarquee:hover .pmarquee__track {
  animation-play-state: paused;
}
@keyframes pscroll {
  from { transform: translateX(0); }
  to { transform: translateX(-50%); }
}
.pcard {
  flex: 0 0 auto;
  width: 250px;
  background: var(--eduhive-white2);
  border-radius: 16px;
  padding: 22px;
  border-top: 4px solid var(--eduhive-secondary);
}
.pcard b {
  display: inline-flex;
  width: 36px;
  height: 36px;
  border-radius: 10px;
  background: var(--eduhive-base);
  color: #fff;
  font-size: 14px;
  font-weight: 800;
  align-items: center;
  justify-content: center;
  margin-bottom: 12px;
}
.pcard h3 {
  font-size: 16.5px;
  margin: 0 0 6px;
  color: var(--eduhive-black);
}
.pcard p {
  margin: 0;
  font-size: 13.5px;
  line-height: 1.5;
  color: var(--eduhive-text);
}

/* CAREER SECTION */
.idcm-career {
  background: var(--eduhive-white2);
}
.career__count {
  text-align: center;
  font-size: 16px;
  color: var(--eduhive-black);
  font-weight: 600;
  margin: -16px 0 30px;
}
.career__count b {
  color: var(--eduhive-secondary);
  font-size: 19px;
}
.career-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 18px;
}
@media (max-width: 991px) {
  .career-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 520px) {
  .career-grid { grid-template-columns: 1fr; }
}
.career-card {
  border-radius: 16px;
  padding: 22px 20px;
  color: #fff;
  min-height: 142px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  transition: transform .3s ease;
  box-shadow: 0 10px 28px rgba(30,21,75,.12);
}
.career-card:hover {
  transform: translateY(-5px);
}
.career-card .cnum {
  font-size: 13px;
  font-weight: 800;
  opacity: .55;
}
.career-card h4 {
  color: #fff;
  font-size: 17px;
  margin: 8px 0 6px;
}
.career-card p {
  margin: 0;
  font-size: 13px;
  color: rgba(255,255,255,.92);
  line-height: 1.5;
}
.cc1 { background: linear-gradient(145deg, #283b8f, #1f2f73); }
.cc2 { background: linear-gradient(145deg, #00a69c, #008f86); }
.cc3 { background: linear-gradient(145deg, #EF802E, #d96d1e); }
.cc4 { background: linear-gradient(145deg, #5a4bd4, #4336b0); }

/* SALARY CALCULATOR */
.idcm-calc {
  background: #fff;
}
.calc__hl {
  background: var(--eduhive-secondary);
  color: #fff;
  padding: 0 12px;
  border-radius: 8px;
  display: inline-block;
}
.calc__grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 28px;
  align-items: stretch;
}
@media (max-width: 860px) {
  .calc__grid { grid-template-columns: 1fr; }
}
.calc__inputs {
  border: 1px solid var(--eduhive-border-color);
  border-radius: 18px;
  padding: 28px;
}
.calc__field {
  margin-bottom: 16px;
}
.calc__row2 {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}
@media (max-width: 480px) {
  .calc__row2 { grid-template-columns: 1fr; }
}
.calc__field label {
  display: block;
  font-size: 13.5px;
  font-weight: 700;
  color: var(--eduhive-black);
  margin: 0 0 6px;
}
.calc__field select {
  width: 100%;
  padding: 12px 14px;
  border: 1px solid var(--eduhive-border-color);
  border-radius: 10px;
  font-family: inherit;
  font-size: 14px;
  color: var(--eduhive-black);
  background: #fff;
}
.calc__field select:focus {
  outline: none;
  border-color: var(--eduhive-base);
}
.calc__skills {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 8px;
}
.calc__skill {
  cursor: pointer;
  border: 1px solid var(--eduhive-border-color);
  background: #fff;
  color: var(--eduhive-black);
  font-family: inherit;
  font-size: 13px;
  font-weight: 600;
  padding: 7px 14px;
  border-radius: 40px;
  transition: all .25s ease;
}
.calc__skill:hover {
  border-color: var(--eduhive-secondary);
  color: var(--eduhive-secondary);
}
.calc__skill.on {
  background: var(--eduhive-secondary);
  border-color: var(--eduhive-secondary);
  color: #fff;
  box-shadow: 0 4px 12px rgba(239,128,46,.25);
}
.calc__meta {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 14px;
  font-size: 12.5px;
  color: var(--eduhive-text);
}
.calc__reset {
  cursor: pointer;
  color: var(--eduhive-base);
  font-weight: 700;
  text-decoration: underline;
  background: none;
  border: none;
  font-family: inherit;
  font-size: 12.5px;
}
.calc__result {
  background: var(--eduhive-base);
  border-radius: 18px;
  padding: 30px;
  color: #fff;
  display: flex;
  flex-direction: column;
  box-shadow: 0 16px 40px rgba(40,59,143,.22);
}
.calc__rlabel {
  font-size: 12px;
  letter-spacing: .08em;
  text-transform: uppercase;
  color: rgba(255,255,255,.7);
  margin: 0 0 8px;
  font-weight: 700;
}
.calc__amt {
  font-size: 34px;
  font-weight: 800;
  color: var(--eduhive-secondary);
  line-height: 1.1;
}
.calc__amt small {
  font-size: 16px;
  color: rgba(255,255,255,.8);
  font-weight: 600;
}
.calc__ctc {
  font-size: 14.5px;
  color: rgba(255,255,255,.8);
  margin: 4px 0 14px;
}
.calc__tags {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin: 0 0 20px;
}
.calc__tags span {
  background: rgba(255,255,255,.14);
  border-radius: 20px;
  padding: 5px 12px;
  font-size: 12px;
  font-weight: 700;
}
.calc__gh {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin: 0 0 10px;
  gap: 10px;
}
.calc__gh b {
  font-size: 11.5px;
  letter-spacing: .06em;
  text-transform: uppercase;
  color: rgba(255,255,255,.7);
  font-weight: 700;
}
.calc__toggle {
  display: inline-flex;
  background: rgba(255,255,255,.14);
  border-radius: 30px;
  padding: 3px;
  flex-shrink: 0;
}
.calc__toggle button {
  border: none;
  background: none;
  color: rgba(255,255,255,.85);
  font-family: inherit;
  font-size: 12px;
  font-weight: 700;
  padding: 5px 12px;
  border-radius: 30px;
  cursor: pointer;
  transition: all .2s;
}
.calc__toggle button.on {
  background: var(--eduhive-secondary);
  color: #fff;
}
.calc__bars {
  display: flex;
  align-items: flex-end;
  gap: 6px;
  height: 90px;
  margin: 0 0 20px;
}
.calc__bar {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: flex-end;
  gap: 5px;
  height: 100%;
}
.calc__bar i {
  width: 100%;
  background: rgba(255,255,255,.25);
  border-radius: 4px 4px 0 0;
  transition: height .4s ease, background .3s;
}
.calc__bar.on i {
  background: var(--eduhive-secondary);
}
.calc__bar em {
  font-style: normal;
  font-size: 9.5px;
  color: rgba(255,255,255,.65);
}
.calc__fits {
  margin: 0 0 20px;
}
.calc__fits h5 {
  font-size: 12px;
  letter-spacing: .06em;
  text-transform: uppercase;
  color: rgba(255,255,255,.7);
  font-weight: 700;
  margin: 0 0 10px;
}
.calc__fit {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  padding: 9px 0;
  border-bottom: 1px solid rgba(255,255,255,.12);
  font-size: 13.5px;
}
.calc__fit b {
  color: var(--eduhive-secondary);
  font-weight: 700;
  white-space: nowrap;
}
.calc__cta {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
  margin-top: auto;
}
.calc__cta .eduhive-btn {
  padding: 12px 20px;
  font-size: 14px;
}
.calc__disc {
  font-size: 11.5px;
  color: rgba(255,255,255,.55);
  line-height: 1.5;
  margin: 16px 0 0;
}

/* CENTRE GALLERY */
.idcm-gallery {
  background: #fff;
}
.gallery__tabs {
  display: flex;
  justify-content: center;
  gap: 12px;
  flex-wrap: wrap;
  margin: 0 0 34px;
}
.gallery__tab {
  cursor: pointer;
  border: 1px solid var(--eduhive-border-color);
  background: #fff;
  color: var(--eduhive-black);
  font-family: inherit;
  font-weight: 700;
  font-size: 15px;
  padding: 10px 26px;
  border-radius: 40px;
  transition: all .3s ease;
}
.gallery__tab:hover {
  border-color: var(--eduhive-base);
  color: var(--eduhive-base);
}
.gallery__tab.active {
  background: var(--eduhive-base);
  color: #fff;
  border-color: var(--eduhive-base);
  box-shadow: 0 4px 14px rgba(40,59,143,.2);
}
.gallery__panel {
  display: none;
}
.gallery__panel.active {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
}
@media (max-width: 767px) {
  .gallery__panel.active {
    grid-template-columns: 1fr;
  }
}
.gtile {
  border-radius: 16px;
  min-height: 220px;
  display: flex;
  align-items: flex-end;
  padding: 18px;
  color: #fff;
  font-weight: 700;
  font-size: 15px;
  background-size: cover;
  background-position: center;
  position: relative;
  overflow: hidden;
  box-shadow: 0 8px 24px rgba(0,0,0,.08);
}
.gtile::before {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, transparent 40%, rgba(32,16,75,.85) 100%);
}
.gtile span {
  position: relative;
  z-index: 1;
  background: rgba(0,0,0,.45);
  padding: 6px 14px;
  border-radius: 8px;
  font-size: 13px;
}

/* FAQ */
.faq-list {
  max-width: 860px;
  margin: 0 auto;
  display: grid;
  gap: 14px;
}
.faq {
  background: #fff;
  border: 1px solid var(--eduhive-border-color);
  border-radius: 14px;
  overflow: hidden;
  transition: border-color .25s ease;
}
.faq[open] {
  border-color: var(--eduhive-base);
}
.faq summary {
  cursor: pointer;
  list-style: none;
  padding: 20px 24px;
  font-weight: 700;
  font-size: 17px;
  color: var(--eduhive-black);
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 16px;
}
.faq summary::-webkit-details-marker { display: none; }
.faq summary::after {
  content: "+";
  font-size: 24px;
  color: var(--eduhive-base);
  font-weight: 700;
  line-height: 1;
}
.faq[open] summary::after {
  content: "\2013";
}
.faq__body {
  padding: 0 24px 22px;
  font-size: 15px;
  line-height: 1.7;
  color: var(--eduhive-text);
}

/* FINAL CTA BAND */
.idcm-band {
  background: linear-gradient(115deg, rgba(40,59,143,.97), rgba(0,166,156,.9)), #1b2a66;
  color: #fff;
  border-radius: 24px;
  padding: 48px;
  text-align: center;
  box-shadow: 0 20px 50px rgba(40,59,143,.25);
}
@media (max-width: 767px) {
  .idcm-band { padding: 32px 22px; }
}
.idcm-band h2 {
  color: #fff;
  font-size: 32px;
  margin: 0 0 12px;
}
.idcm-band p {
  color: rgba(255,255,255,.92);
  margin: 0 0 24px;
  font-size: 16px;
  max-width: 680px;
  margin-left: auto;
  margin-right: auto;
}
.idcm-band__cta {
  display: flex;
  gap: 14px;
  justify-content: center;
  flex-wrap: wrap;
}

.anchor {
  scroll-margin-top: 90px;
}
</style>
@endsection

@section('content')
<div class="idcm-page">

  <!-- HERO SECTION -->
  <section class="section-institute-banner-wrapper">
    <div class="section-institute-banner-wrapper__background-shape"></div>
      <div class="container">
          <div class="row align-items-center g-5">

              <!-- Banner Content -->
              <div class="col-12 col-lg-7">
                  <div class="section-institute-banner-wrapper__content">

                      <div class="section-institute-banner-wrapper__location-pill">
                          <i class="fas fa-map-marker-alt"></i>
                          <span>IDCM <span class="section-institute-banner-wrapper__separator">•</span> {{ $contentMain->institute_banner_wrapper }}</span>
                      </div>

                      <h1 class="section-institute-banner-wrapper__title">
                          Digital Marketing Institute
                          <span>{{ $contentMain->institute_display_name }}</span>
                      </h1>

                      <p class="section-institute-banner-wrapper__description">
                          {{ $contentMain->excerpt }}
                      </p>

                      <!-- Address -->
                      <div class="section-institute-banner-wrapper__address">
                          <div class="section-institute-banner-wrapper__address-icon">
                              <i class="fas fa-map-marked-alt"></i>
                          </div>

                          <div>
                              <strong>Our Institute Address</strong>
                              <p>{{ $contentMain->address }}</p>
                          </div>
                      </div>
                      <div class="section-institute-banner-wrapper__address">
                          <div class="section-institute-banner-wrapper__address-icon">
                              <i class="fas fa-phone-alt"></i>
                          </div>

                          <div>
                              <strong>Contact Us</strong>
                                {!! $contentMain->institute_contact_number !!}
                          </div>
                      </div>
                      <div class="section-institute-banner-wrapper__highlights">
                          {!! $contentMain->institute_banner_highlights !!}
                      </div>
                  </div>

                  <!-- Partner Badges -->
                <div class="section-institute-banner-wrapper__partners d-lg-none d-block">
                    <span class="section-institute-banner-wrapper__partners-label mb-4">
                        Official Partners
                    </span>

                    <div class="section-institute-banner-wrapper__partner-list">
                        <div class="section-institute-banner-wrapper__partner-badge">
                          <img src="https://www.myidcm.com/assets/frontend/images/meta-pertner.webp" alt="" class="img-fluid">
                        </div>

                        <div class="section-institute-banner-wrapper__partner-badge">
                          <img src="https://www.myidcm.com/assets/frontend/images/google-partner.webp" alt="" class="img-fluid">
                        </div>

                        <div class="section-institute-banner-wrapper__partner-badge">
                          <img src="https://www.myidcm.com/assets/frontend/images/nsdc-logo.webp" alt="" class="img-fluid">
                        </div>
                    </div>
                </div>


              </div>
              <!-- Enquiry Form -->
              <div class="col-lg-5">
                <div class=" form-one">
                  <div class="form-one__group">
                    <form id="bannerLeadCaptureForm" class="contact-page__form" action="{{ route('capture-lead')}}"
                      method="post">
                      @csrf
                      @include('common.leadCaptureFormField')
                    </form>
                  </div>
                </div>

                <!-- Partner Badges -->
                <div class="section-institute-banner-wrapper__partners d-none d-lg-block">
                    <span class="section-institute-banner-wrapper__partners-label">
                        Official Partners
                    </span>

                    <div class="section-institute-banner-wrapper__partner-list">
                        <div class="section-institute-banner-wrapper__partner-badge">
                          <img src="https://www.myidcm.com/assets/frontend/images/meta-pertner.webp" alt="" class="img-fluid">
                        </div>

                        <div class="section-institute-banner-wrapper__partner-badge">
                          <img src="https://www.myidcm.com/assets/frontend/images/google-partner.webp" alt="" class="img-fluid">
                        </div>

                        <div class="section-institute-banner-wrapper__partner-badge">
                          <img src="https://www.myidcm.com/assets/frontend/images/nsdc-logo.webp" alt="" class="img-fluid">
                        </div>
                    </div>
                </div>
              </div>
          </div>
      </div>
  </section>

  <!-- USP BAR -->
  <div class="idcm-usp-bar">
    <div class="container">
      <div class="idcm-usp-bar__grid">
        <div class="idcm-usp-item">
          <span class="idcm-usp-item__icon">
            <svg viewBox="0 0 24 24"><path d="M12 1 3 5v6c0 5.5 3.8 10.7 9 12 5.2-1.3 9-6.5 9-12V5l-9-4zm-1 15-4-4 1.4-1.4L11 13.2l5.6-5.6L18 9z"/></svg>
          </span>
          <div>
            <div class="idcm-usp-item__t">100% Job Guarantee</div>
            <div class="idcm-usp-item__s">Diploma &amp; Advanced Diploma</div>
          </div>
        </div>
        <div class="idcm-usp-item">
          <span class="idcm-usp-item__icon">
            <svg viewBox="0 0 24 24"><path d="M12 2 2 7l10 5 10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
          </span>
          <div>
            <div class="idcm-usp-item__t">AI-Integrated</div>
            <div class="idcm-usp-item__s">Current-tool curriculum</div>
          </div>
        </div>
        <div class="idcm-usp-item">
          <span class="idcm-usp-item__icon">
            <svg viewBox="0 0 24 24"><path d="M3 3h18v4H3zM3 10h11v11H3zM16 10h5v11h-5z"/></svg>
          </span>
          <div>
            <div class="idcm-usp-item__t">Live Projects</div>
            <div class="idcm-usp-item__s">36+ real campaigns</div>
          </div>
        </div>
        <div class="idcm-usp-item">
          <span class="idcm-usp-item__icon">
            <svg viewBox="0 0 24 24"><path d="M20 6h-4V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2H4a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2zm-6 0h-4V4h4z"/></svg>
          </span>
          <div>
            <div class="idcm-usp-item__t">Paid Internship</div>
            <div class="idcm-usp-item__s">Diploma &amp; Advanced Diploma</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ABOUT SECTION -->
  <section class="section-space idcm-about anchor" id="about">
    <div class="container">
      <div class="idcm-about__grid">
        <div class="idcm-about__media">
          <div class="idcm-about__img" style="background-image: url('{{ getSizedImage($contentMain->institute_head_image_name) }}');">
            <span>{{ $contentMain->idcm_institute_header_name }}</span>
          </div>
          <div class="idcm-about__quote">
            <div class="idcm-about__qhead">
              <div class="idcm-about__avatar">{{ $contentMain->idcm_about_avatar }}</div>
              <div>
                <b>{{ $contentMain->idcm_institute_header_name }}</b>
                <span>{{ $contentMain->institute_header_designation }}</span>
              </div>
            </div>
            <p>{{ $contentMain->institutional_message }}</p>
          </div>
        </div>

        <div class="idcm-about__copy">
          <span class="idcm-about__eyebrow">{{ $contentMain->about_idcm_location }}</span>
          <h2>AI-Powered Digital Marketing Course in <span>{{ $contentMain->about_section_heading_tag }}</span></h2>
          {!! $contentMain->about_section_description !!}
          
          <div class="idcm-about__facts">
            <div class="idcm-about__fact">
              <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
              MMI Sessions
            </div>
            <div class="idcm-about__fact">
              <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
              Learn AI Tools
            </div>
            <div class="idcm-about__fact">
              <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
              {{ $contentMain->training_language }}
            </div>
            <div class="idcm-about__fact">
              <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
              Industry-Demand Curriculum
            </div>
          </div>

          <a class="idcm-about__more" href="{{ url('/about-us') }}">Know More About IDCM &rarr;</a>
        </div>
      </div>
    </div>
  </section>

  <!-- CONTACT & Institute LOCATION -->
  <section class="section-space idcm-contact anchor" id="location">
    <div class="container">
      <div class="sec-title sec-title--center">
        <p class="sec-title__tagline">Visit our Institute</p>
        <h2 class="sec-title__title">{!! $contentMain->contact_location_heading !!}</h2>
        <p>{{ $contentMain->contact_location_description }}</p>
      </div>

      <div class="idcm-contact__grid">
        <div class="idcm-contact__card">
          <div class="idcm-contact__row">
            <div class="ic"><svg viewBox="0 0 24 24"><path d="M12 2C8 2 5 5 5 9c0 5 7 13 7 13s7-8 7-13c0-4-3-7-7-7zm0 9.5A2.5 2.5 0 1 1 12 6a2.5 2.5 0 0 1 0 5.5z"/></svg></div>
            <div>
              <h4>Institute Address</h4>
              <p>{{ $contentMain->contact_location_address }}</p>
            </div>
          </div>

          <div class="idcm-contact__row">
            <div class="ic"><svg viewBox="0 0 24 24"><path d="M6.6 10.8a15.5 15.5 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.6 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.4 11.4 0 0 0 .6 3.6 1 1 0 0 1-.25 1z"/></svg></div>
            <div>
              <h4>Phone &amp; WhatsApp</h4>
              {!! $contentMain->phone_whatsapp !!}
            </div>
          </div>

          <div class="idcm-contact__row">
            <div class="ic"><svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg></div>
            <div>
              <h4>Email Support</h4>
              <p><a href="mailto:info@myidcm.com" style="color:inherit;">info@myidcm.com</a></p>
            </div>
          </div>

          <div class="idcm-contact__pills">
            <div class="idcm-contact__pill">
              <svg viewBox="0 0 24 24"><path d="M9 16.2L4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4L9 16.2z"/></svg>
              Air-conditioned smart classroom labs with workstations
            </div>
            <div class="idcm-contact__pill">
              <svg viewBox="0 0 24 24"><path d="M9 16.2L4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4L9 16.2z"/></svg>
              1-on-1 career counselling, portfolio review &amp; doubt clearing
            </div>
            <div class="idcm-contact__pill">
              <svg viewBox="0 0 24 24"><path d="M9 16.2L4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4L9 16.2z"/></svg>
              Dedicated placement cell connecting with 200+ recruiters
            </div>
          </div>
        </div>

        <div class="idcm-contact__map">
          {!! $contentMain->google_map !!}
          <div class="idcm-contact__map-inner">
            <strong style="display:block;font-size:20px;margin-bottom:6px;color:#fff;">{{ $contentMain->google_map_heading }}</strong>
            <p style="color:rgba(255,255,255,.9);font-size:14px;margin:0 0 16px;">{{ $contentMain->opening_time }}</p>
             {!! $contentMain->open_google_map !!}
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- HOW TO REACH US (FUNCTIONALITY) -->
@php
  $instSlug = $contentMain->slug ?? 'kolkata';
@endphp
<section class="section-space idcm-reach anchor" id="reach"
  data-reach-json="/public/institute/{{$instSlug}}/reach.json"
  data-fallback-json="/public/institute/{{$instSlug}}/reach.json">
    <div class="container">
      <div class="sec-title sec-title--center">
        <p class="sec-title__tagline">How to reach us</p>
        <h2 class="sec-title__title">{{ $contentMain->how_to_reach_heading }}</h2>
        <p>Pick your starting point for the best route, transport options and live, one-tap Google Maps directions.</p>
      </div>

      <div class="idcm-reach__grid">
        <div class="idcm-reach__origins">
          <h4>Choose your starting point</h4>
          <div class="idcm-reach__list" id="r-list">
            {!! $contentMain->route_area !!}
          </div>

          <div class="idcm-connectivity-bar d-none d-lg-block">
              {!! $contentMain->idcm_connectivity_bar !!}
          </div>
        </div>

        <div class="idcm-reach__panel">
          <p class="idcm-reach__to">Find Your Way to IDCM</p>
          <div class="idcm-reach__from" id="r-from">Route Discovery</div>
          <div class="idcm-reach__dist" id="r-dist">Your directions are loading</div>
          
          <div id="r-modes"></div>

          <div class="idcm-reach__btns">
            <a class="eduhive-btn eduhive-btn--primary" id="r-transit" target="_blank" rel="noopener" href="#">Directions in Google Maps &rarr;</a>
            <a class="eduhive-btn eduhive-btn--border" id="r-drive" target="_blank" rel="noopener" href="#">By Road</a>
          </div>
          <p class="idcm-reach__disc">Distances and travel times are approximate and vary with traffic and metro timings. Tap the button for live, exact directions in Google Maps.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- COURSES SECTION -->
  <section class="idcm-course-table-wrapper" id="courses">
    <div class="container">
      <header>
        <p>EXPLORE OUR COURSES</p>
        <h2>Digital Marketing Courses at <strong>{{ $contentMain->course_section_heading }}</strong></h2>
        <p>Five programmes, from a short practical course to a full career specialisation. Every course is hands-on.</p>
      </header>

      <div class="course-table-scroll">
        <table>
          <thead>
            <tr>
              <th>Course Name</th>
              <th>Duration</th>
              <th>Modules</th>
              <th>Course Highlights</th>
              <th>Options</th>
            </tr>
          </thead>

          <tbody>
            <tr>
              <td>
                <div class="course-name">
                  <h3>
                    <a href="https://www.myidcm.com/courses/advanced-digital-marketing-course">
                      Advanced Diploma in Digital Marketing
                    </a>
                  </h3>
                  <p>Career-focused digital marketing programme</p>
                </div>
              </td>
              <td><strong>9 Months</strong></td>
              <td><strong>22 Modules</strong></td>
              <td>
                <ul>
                  <li>100% Job Guarantee</li>
                  <li>6-Month Paid Internship</li>
                  <li>36+ Live Projects</li>
                  <li>70+ Tools</li>
                  <li>21 Certifications</li>
                </ul>
              </td>
              <td>
                <div class="course-actions">
                  <a href="#lead-generate-popup" class="open-popup-link">Brochure</a>
                  <a href="https://www.myidcm.com/courses/advanced-digital-marketing-course">Know More ↗</a>
                </div>
              </td>
            </tr>

            <tr>
              <td>
                <div class="course-name">
                  <h3>
                    <a href="https://www.myidcm.com/courses/diploma-in-digital-marketing">
                      Diploma in Digital Marketing
                    </a>
                  </h3>
                  <p>Practical training for career development</p>
                </div>
              </td>
              <td><strong>6 Months</strong></td>
              <td><strong>15 Modules</strong></td>
              <td>
                <ul>
                  <li>100% Job Guarantee</li>
                  <li>Paid Internship</li>
                  <li>18+ Live Projects</li>
                  <li>40+ Automation Tools</li>
                  <li>12 Certifications</li>
                </ul>
              </td>
              <td>
                <div class="course-actions">
                  <a href="#lead-generate-popup" class="open-popup-link">Brochure</a>
                  <a href="https://www.myidcm.com/courses/diploma-in-digital-marketing">Know More ↗</a>
                </div>
              </td>
            </tr>

            <tr>
              <td>
                <div class="course-name">
                  <h3>
                    <a href="https://www.myidcm.com/courses/digital-marketing-certification-course">
                      Certificate in Digital Marketing
                    </a>
                  </h3>
                  <p>Build essential digital marketing skills</p>
                </div>
              </td>
              <td><strong>3 Months</strong></td>
              <td><strong>12 Modules</strong></td>
              <td>
                <ul>
                  <li>Placement Assistance</li>
                  <li>Hands-On Training</li>
                  <li>15+ Live Projects</li>
                  <li>20 Tools</li>
                  <li>6 Certifications</li>
                </ul>
              </td>
              <td>
                <div class="course-actions">
                  <a href="#lead-generate-popup" class="open-popup-link">Brochure</a>
                  <a href="https://www.myidcm.com/courses/digital-marketing-certification-course">Know More ↗</a>
                </div>
              </td>
            </tr>

            <tr>
              <td>
                <div class="course-name">
                  <h3>
                    <a href="https://www.myidcm.com/courses/google-ads-certification-course">
                      Google Ads Certification
                    </a>
                  </h3>
                  <p>Learn search advertising and live campaigns</p>
                </div>
              </td>
              <td><strong>14 Hours</strong></td>
              <td><strong>7 Modules</strong></td>
              <td>
                <ul>
                  <li>100% Practical Training</li>
                  <li>Live Campaign Practice</li>
                </ul>
              </td>
              <td>
                <div class="course-actions">
                  <a href="#lead-generate-popup" class="open-popup-link">Brochure</a>
                  <a href="https://www.myidcm.com/courses/google-ads-certification-course">Know More ↗</a>
                </div>
              </td>
            </tr>

            <tr>
              <td>
                <div class="course-name">
                  <h3>
                    <a href="https://www.myidcm.com/courses/facebook-ads-course">
                      Facebook Ads Course
                    </a>
                  </h3>
                  <p>Learn paid social advertising and campaigns</p>
                </div>
              </td>
              <td><strong>8 Hours</strong></td>
              <td><strong>4 Modules</strong></td>
              <td>
                <ul>
                  <li>100% Practical Training</li>
                  <li>Live Campaign Practice</li>
                </ul>
              </td>
              <td>
                <div class="course-actions">
                  <a href="#lead-generate-popup" class="open-popup-link">Brochure</a>
                  <a href="https://www.myidcm.com/courses/facebook-ads-course">Know More ↗</a>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- WHO CAN UPSKILL (MARQUEE) -->
  <section class="section-space idcm-who anchor" id="who">
    <div class="container">
      <div class="sec-title sec-title--center">
        <p class="sec-title__tagline">Is it for you?</p>
        <h2 class="sec-title__title">Who Can Upskill with AI-Powered Digital Marketing Training?</h2>
        <p>Almost anyone can start a digital marketing career. See where you fit.</p>
      </div>
    </div>

    <div class="container">
      <div class="pmarquee">
        <div class="pmarquee__track">
          <div class="pcard"><b>01</b><h3>After Class 12</h3><p>Start a job-ready career early with high-growth practical skills.</p></div>
          <div class="pcard"><b>02</b><h3>College Students</h3><p>Build a real career portfolio alongside your degree.</p></div>
          <div class="pcard"><b>03</b><h3>Freshers</h3><p>Land your first high-paying job with 100% job guarantee.</p></div>
          <div class="pcard"><b>04</b><h3>Career Switchers</h3><p>Seamlessly transition into digital marketing from any background.</p></div>
          <div class="pcard"><b>05</b><h3>Working Professionals</h3><p>Upskill in generative AI &amp; automation without quitting your job.</p></div>
          <div class="pcard"><b>06</b><h3>Owners &amp; Freelancers</h3><p>Scale business leads and generate global freelance revenue.</p></div>
          
          <!-- Duplicate for seamless infinite loop -->
          <div class="pcard" aria-hidden="true"><b>01</b><h3>After Class 12</h3><p>Start a job-ready career early with high-growth practical skills.</p></div>
          <div class="pcard" aria-hidden="true"><b>02</b><h3>College Students</h3><p>Build a real career portfolio alongside your degree.</p></div>
          <div class="pcard" aria-hidden="true"><b>03</b><h3>Freshers</h3><p>Land your first high-paying job with 100% job guarantee.</p></div>
          <div class="pcard" aria-hidden="true"><b>04</b><h3>Career Switchers</h3><p>Seamlessly transition into digital marketing from any background.</p></div>
          <div class="pcard" aria-hidden="true"><b>05</b><h3>Working Professionals</h3><p>Upskill in generative AI &amp; automation without quitting your job.</p></div>
          <div class="pcard" aria-hidden="true"><b>06</b><h3>Owners &amp; Freelancers</h3><p>Scale business leads and generate global freelance revenue.</p></div>
        </div>
      </div>
    </div>
  </section>

  <!-- CAREER SECTION -->
<section class="section-space career">
    <div class="container">

        <div class="career-layout">

            <!-- Left Introduction Panel -->
            <div class="career-intro">
                <p class="career-label">CAREER OPPORTUNITIES</p>

                <h2>
                    Your Career
                    <strong>After IDCM</strong>
                </h2>

                <p class="career-intro-text">
                    Turn your digital marketing skills into real career
                    opportunities. Explore the roles you can pursue after
                    learning digital marketing at IDCM.
                </p>

                <div class="career-stat">
                    <strong>8+</strong>
                    <p>Career Paths to Explore</p>
                </div>

                <a href="#lead-generate-popup" class="career-cta open-popup-link">
                    Start Your Journey
                    <strong aria-hidden="true">↗</strong>
                </a>

                <div class="career-decoration career-decoration-one"></div>
                <div class="career-decoration career-decoration-two"></div>
            </div>

            <!-- Right Career Options -->
            <div class="career-options">

                <div class="career-options-heading">
                    <div>
                        <p class="career-eyebrow">FIND YOUR DIRECTION</p>
                        <h3>Where can your skills take you?</h3>
                    </div>

                    <strong class="career-heading-icon" aria-hidden="true">✳</strong>
                </div>

                <ul>
                    <li>
                        <strong>01</strong>
                        <strong>SEO Executive</strong>
                        <p>Rank websites and grow organic traffic.</p>
                    </li>

                    <li>
                        <strong>02</strong>
                        <strong>Performance Marketer</strong>
                        <p>Run paid campaigns and optimize conversions.</p>
                    </li>

                    <li>
                        <strong>03</strong>
                        <strong>Social Media Executive</strong>
                        <p>Build brands and engage online communities.</p>
                    </li>

                    <li>
                        <strong>04</strong>
                        <strong>Content &amp; Copywriter</strong>
                        <p>Create content that attracts and converts.</p>
                    </li>

                    <li>
                        <strong>05</strong>
                        <strong>Digital Marketing Executive</strong>
                        <p>Coordinate digital campaigns across channels.</p>
                    </li>

                    <li>
                        <strong>06</strong>
                        <strong>Email &amp; CRM Marketer</strong>
                        <p>Nurture leads and strengthen customer retention.</p>
                    </li>

                    <li>
                        <strong>07</strong>
                        <strong>E-commerce Marketer</strong>
                        <p>Promote online stores and grow sales.</p>
                    </li>

                    <li>
                        <strong>08</strong>
                        <strong>Freelancer / Agency</strong>
                        <p>Work with clients or build your own agency.</p>
                    </li>
                </ul>

            </div>
        </div>
    </div>
</section>

  <!-- SALARY CALCULATOR (FUNCTIONALITY) -->
  <section class="section-space idcm-calc anchor" id="salary"
    data-salary-json="/public/institute/{{ $contentMain->slug }}/salary.json"
    data-fallback-json="/public/institute/{{ $contentMain->slug }}/salary.json">
    <div class="container">
      <div class="sec-title">
        <p class="sec-title__tagline">Plan your career</p>
        <h2 class="sec-title__title">Digital Marketing &amp; AI Salary Calculator for <span class="calc__hl">{{ $contentMain->salary_calculator_section_heading }}</span></h2>
        <p>Pick a role, your experience and your skills to see an estimated salary range, how it grows, and the roles that fit you best.</p>
      </div>

      <div class="calc__grid">
        <!-- Input controls -->
        <div class="calc__inputs">
          <div class="calc__field">
            <label for="c-role">Job role</label>
            <select id="c-role">
              <option value="dme">Digital Marketing Executive</option>
              <option value="seo">SEO Executive</option>
              <option value="perf">Performance Marketing Executive</option>
              <option value="ppc">PPC Specialist</option>
              <option value="smm">Social Media Executive</option>
              <option value="content">Content Marketing Executive</option>
            </select>
          </div>

          <div class="calc__row2">
            <div class="calc__field">
              <label for="c-type">Job type</label>
              <select id="c-type">
                <option value="ft">Full-time</option>
                <option value="intern">Internship</option>
                <option value="free">Freelance</option>
              </select>
            </div>
            <div class="calc__field">
              <label for="c-exp">Experience</label>
              <select id="c-exp">
                <option value="0">Fresher / 0 years</option>
                <option value="1">0 to 1 year</option>
                <option value="2">1 to 2 years</option>
                <option value="3">2 to 3 years</option>
                <option value="4">3 to 5 years</option>
                <option value="5">5 to 8 years</option>
                <option value="6">8 to 12 years</option>
                <option value="7">12+ years</option>
              </select>
            </div>
          </div>

          <div class="calc__row2">
            <div class="calc__field">
              <label for="c-co">Company type</label>
              <select id="c-co">
                <option value="all">All Companies</option>
                <option value="startup">Startup</option>
                <option value="agency">Agency</option>
                <option value="mnc">MNC / Large Enterprise</option>
              </select>
            </div>
          </div>

          <div class="calc__field">
            <label>Your skills (tap to toggle)</label>
            <div class="calc__skills" id="c-skills"></div>
          </div>

          <div class="calc__meta">
            <span>Estimates based on job market data</span>
           
          </div>
        </div>

        <!-- Dynamic Output Display -->
        <div class="calc__result">
          <p class="calc__rlabel" id="c-rlabel">Estimated monthly salary</p>
          <div class="calc__amt" id="c-amt">&mdash;</div>
          <div class="calc__ctc" id="c-ctc"></div>
          <div class="calc__tags" id="c-tags"></div>

          <div class="calc__gh">
            <b>Growth by experience</b>
            <span class="calc__toggle">
              <button type="button" id="c-m" class="on">Month</button>
              <button type="button" id="c-y">Year</button>
            </span>
          </div>

          <div class="calc__bars" id="c-bars"></div>

          <div class="calc__fits">
            <h5>Roles that also fit you</h5>
            <div id="c-fits"></div>
          </div>

          <div class="calc__cta">
            <a class="eduhive-btn eduhive-btn--primary" href="{{ url('/placements') }}">Explore Student Placements &rarr;</a>
            <a class="eduhive-btn eduhive-btn--border open-popup-link" href="#lead-generate-popup">Talk to a Career Advisor</a>
          </div>

          <p class="calc__disc">Indicative market estimates for Kolkata based on role, experience and skills. These are not a placement or salary guarantee. Actual offers depend on the hiring company, your campaign portfolio, and the interview performance.</p>
        </div>
      </div>
    </div>
  </section>

    <!-- @if(!empty($galleryImg))
    <section class="gallery-page my-5">
        <div class="container">
            <div class="sec-title sec-title--center wow fadeInUp" data-wow-duration="1500ms" data-wow-delay="00ms">
                <h3 class="sec-title__title"><span class="sec-title__title__shape"><span class="sec-title__title__text">Events</span> <span>and</span> <span class="sec-title__title__text">Activities</span></span></h3>
            </div>
            <div class="gallery-page__filter">
                <ul class="list-unstyled post-filter gallery-page__filter__list">
                    @foreach($galleryImg as $key => $gallery)
                    <li class="eduhive-btn" data-filter=".{{ $key }}"><span>{{ $gallery['name'] }}</span></li>
                    @endforeach
                    
                </ul>
            </div>
            <div class="row masonry-layout filter-layout">
                @foreach($galleryImg as $key => $gallery)
                    @foreach($gallery['images'] as $img)
                    <div class="col-lg-3 col-md-6 filter-item {{ $key }}">
                        <div class="gallery-page__card">
                            <img src="{{url('/public/gallery/'.$img)}}" alt="">
                            <div class="gallery-page__card__hover">
                                <a href="{{url('/public/gallery/'.$img)}}" class="img-popup">
                                    <span class="gallery-page__card__icon"></span>
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @endforeach
            </div>
        </div>
    </section>
    @endif -->


    
<!-- @if(!empty($galleryImg))
<section class="gallery-page my-5">
    <div class="container">

        <div class="sec-title sec-title--center">
            <h3 class="sec-title__title">
                <span class="sec-title__title__shape">
                    <span class="sec-title__title__text">Events</span>
                    <span>and</span>
                    <span class="sec-title__title__text">Activities</span>
                </span>
            </h3>
        </div>

        <div class="gallery-page__filter">
            <ul class="list-unstyled post-filter gallery-page__filter__list">
                @foreach($galleryImg as $key => $gallery)
                <li class="eduhive-btn" data-filter=".{{ $key }}">
                    <span>{{ $gallery['name'] }}</span>
                </li>
                @endforeach
            </ul>
        </div>

        <div class="row masonry-layout filter-layout">

            @foreach($galleryImg as $key => $gallery)

                @php
                    $totalImages = count($gallery['images']);
                @endphp

                @foreach($gallery['images'] as $index => $img)

                <div class="col-lg-3 col-md-6 filter-item {{ $key }} gallery-mobile-item">

                    <div class="gallery-page__card">

                        <img src="{{ url('/public/gallery/'.$img) }}" alt="Gallery Image">

                        <div class="gallery-page__card__hover">
                            <a href="{{ url('/public/gallery/'.$img) }}"
                               class="img-popup"
                               data-group="gallery-{{ $key }}">
                                <span class="gallery-page__card__icon"></span>
                            </a>
                        </div>

                        {{-- Mobile + More Tile --}}
                        @if($index == 3 && $totalImages > 4)
                        <div class="gallery-mobile-more">
                            <a href="{{ url('/public/gallery/'.$img) }}"
                               class="img-popup gallery-mobile-more__link"
                               data-group="gallery-{{ $key }}">
                                +{{ $totalImages - 3 }}
                            </a>
                        </div>
                        @endif

                    </div>

                </div>

                @endforeach

            @endforeach

        </div>

    </div>
</section>
@endif -->




@if(!empty($galleryImg))
<section class="gallery-page my-5" id="gallerySection">
    <div class="container">

        <div class="sec-title sec-title--center">
            <h3 class="sec-title__title">
                <span class="sec-title__title__shape">
                    <span class="sec-title__title__text">Events</span>
                    <span>and</span>
                    <span class="sec-title__title__text">Activities</span>
                </span>
            </h3>
        </div>

        {{-- Gallery Tabs --}}
        <div class="gallery-filter-wrapper">
            <button type="button"
                    class="gallery-filter-btn active"
                    data-filter="all">
                All
            </button>

            @foreach($galleryImg as $key => $gallery)
                <button type="button"
                        class="gallery-filter-btn"
                        data-filter="{{ $key }}">
                    {{ $gallery['name'] }}
                </button>
            @endforeach
        </div>

        {{-- Gallery Grid --}}
        <div class="gallery-custom-grid">

            @foreach($galleryImg as $key => $gallery)

                @if(!empty($gallery['images']))
                    @foreach($gallery['images'] as $img)

                        <div class="gallery-custom-item"
                             data-category="{{ $key }}">

                            <a href="{{ url('/public/gallery/'.$img) }}"
                               class="gallery-image-link"
                               data-category="{{ $key }}">

                                <img src="{{ url('/public/gallery/'.$img) }}"
                                     alt="{{ $gallery['name'] ?? 'Gallery Image' }}"
                                     loading="lazy">

                                <span class="gallery-image-overlay">
                                    <i class="fa fa-plus"></i>
                                </span>

                                <span class="gallery-image-count"></span>

                            </a>

                        </div>

                    @endforeach
                @endif

            @endforeach

        </div>

    </div>
</section>
@endif





    @include('common.faqs')

  <!-- FINAL CTA BAND -->
  <section class="section-space anchor">
    <div class="container">
      <div class="idcm-band">
        <h2>Ready for the Next Era of Digital Marketing?</h2>
        <p>{{ $contentMain->final_cta_description }}</p>
        <div class="idcm-band__cta">
        {!! $contentMain->call_admission_number !!}
        </div>
      </div>
    </div>
  </section>
  
	@php 
		$googleReviews = getGoogleReviews($contentMain->uuid, null, 6);
		$avatarColors = ['#4285F4', '#34A853', '#EA4335', '#FBBC05', '#7B1FA2', '#009688', '#FF6D00'];
	@endphp
	<section class="google-reviews-section">
		<div class="container">
			<div class="g-summary-card">
				<div class="row align-items-center g-4">
					<div class="col-lg-4 col-md-5 text-center text-md-start">
						<div class="g-brand-badge">
							<svg viewBox="0 0 24 24" width="18" height="18" xmlns="http://www.w3.org/2000/svg">
								<path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
								<path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
								<path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
								<path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
							</svg>
							<span>Google Business Profile </span>
						</div>
						<div class="d-flex align-items-baseline justify-content-center justify-content-md-start gap-3">
							<div class="g-rating-big">{{ $googleReviews->rating }}</div>
							<div>
								<div class="g-stars-row">
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
									<i class="fas fa-star"></i>
								</div>
								<div class="g-total-label">Based on {{ number_format($googleReviews->total) }} reviews</div>
							</div>
						</div>
						<p class="text-muted small mt-2 mb-0">
							<i class="fas fa-check-circle text-success me-1"></i> 100% Authentic Student Feedback Pan-India
						</p>
					</div>
					<div class="col-lg-5 col-md-7">
						<div class="g-histogram">
							@foreach($googleReviews->starCountsinPercents as $key => $value)
								<div class="g-hist-row" title="Click to filter by {{ $key }} stars">
									<span class="g-hist-num">{{ $key }}</span>
									<i class="fas fa-star g-hist-star"></i>
									<div class="g-hist-track">
										<div class="g-hist-fill" style="width: {{ $value }}%;"></div>
									</div>
									<span class="g-hist-pct">{{ $value }}%</span>
								</div>
							@endforeach
						</div>
					</div>
					<div class="col-lg-3 col-md-12">
						<div class="g-action-box">
							<a href="https://search.google.com/local/writereview?placeid={{ $contentMain->place_id ?? 'ChIJZy0u3W53AjoRQ1ZJpw_lQGY' }}" target="_blank" rel="noopener noreferrer" class="g-btn-write-review">
								<i class="fas fa-pen"></i> Write a Review
							</a>
							<ul class="g-trust-list">
								<li><i class="fas fa-check"></i> 100+ Centers Across India </li>
								<li><i class="fas fa-check"></i> 30+ Years Educational Legacy </li>
								<li><i class="fas fa-check"></i> Any Time Job (ATJ) Card </li>
							</ul>
						</div>
					</div>
				</div>
			</div>

			<div class="g-toolbar">
				<div class="row g-3 align-items-center justify-content-between">
					<div class="col-lg-12">
						<div class="g-chips-container">
							<span class="g-chip active" data-filter="all">
								All Reviews ({{ $googleReviews->total }})
							</span>
							<span class="g-chip" data-filter="5star">
                  <i class="fas fa-star text-warning"></i> 5 Stars Only
              </span>
              <span class="g-chip" data-filter="rating" data-rating-val="4">
                  <i class="fas fa-star text-warning"></i> 4 Stars
              </span>
              <span class="g-chip" data-filter="photos">
                  <i class="fas fa-camera text-primary"></i> With Photos
              </span>
              <span class="g-chip" data-filter="course" data-keyword="digital marketing">
                  Digital Marketing
              </span>
              <span class="g-chip" data-filter="course" data-keyword="seo">
                  SEO
              </span>
              <span class="g-chip" data-filter="course" data-keyword="social media">
                  Social Media
              </span>
              <span class="g-chip" data-filter="course" data-keyword="google ads">
                  Google Ads
              </span>
              <span class="g-chip" data-filter="course" data-keyword="performance marketing">
                  Performance Marketing
              </span>
						</div>
					</div>

					<div class="col-lg-4">
						<div class="d-flex gap-2">
							@if(!empty($centers) && (is_array($centers) || $centers instanceof \Countable) && count($centers) > 0)
								<select id="centerFilterSelect" class="g-center-select">
									<option value="">All Centers</option>
									@foreach($centers as $c)
										<option value="{{ strtolower($c->name) }}">{{ $c->name }}</option>
									@endforeach
								</select>
							@endif
						</div>
					</div>
				</div>
			</div>

			<div class="g-reviews-grid" id="reviewsContainer">
				@foreach($googleReviews->reviews as $index=> $rev) 
					<div class="g-review-card" data-rating="{{ (int)round($rev->rating) }}">
						<div>
							<!-- Top Header: Reviewer Info + Google Icon -->
							<div class="g-card-top">
								<div class="g-reviewer-info">
									<div class="g-avatar">
										@if($rev->profile_photo_url)
											<img src="{{ $rev->profile_photo_url }}" alt="{{ $rev->author_name }}" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
											<div class="g-avatar-letter" style="background: {{ $avatarColors[$index % 7] }}; display: none;">{{ strtoupper(substr(trim($rev->author_name), 0, 1)) ?: 'G' }}</div>
										@else
											<div class="g-avatar-letter" style="background: {{ $avatarColors[$index % 7] }};">{{ strtoupper(substr(trim($rev->author_name), 0, 1)) ?: 'G' }}</div>
										@endif
									</div>
									<div class="g-rev-user">
										<div class="g-author-name">{{ $rev->author_name }}</div>
										<div class="g-author-badge">
											<i class="fas fa-check-circle text-primary" style="font-size: 11px;"></i> {{ $rev->badge ?? 'Verified Student'}}
											@if(!empty($rev->institute->name))
												<span class="text-muted ms-1">· 
													<a href="{{ route('view-institute',$rev->institute->slug) }}" class="g-center-link text-decoration-none text-muted" title="View {{ $rev->institute->name }} Details">{{ $rev->institute->name }}</a>
												</span>
											@endif
										</div>
									</div>
								</div>
								<svg class="g-google-icon" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
									<path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
									<path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
									<path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
									<path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
								</svg>
							</div>

							<!-- Stars, Relative Time & Center Location -->
							<div class="g-card-stars-row">
								<div class="g-card-stars">
									@for($s = 1; $s <= 5; $s++)
										@if($s <= $rev->rating)
											<i class="fas fa-star"></i>
										@elseif($s - 0.5 <= $rev->rating)
											<i class="fas fa-star-half-alt"></i>
										@else
											<i class="far fa-star text-muted opacity-50"></i>
										@endif
									@endfor
								</div>
								<span class="g-card-time">{{ timeAgo($rev->review_time) }}</span>
								@if(!empty($rev->institute->name))
									<a href="{{ route('view-institute',$rev->institute->slug) }}" class="g-center-pill g-center-link" title="Training Center: {{ $rev->institute->name }}">
										<i class="fas fa-map-marker-alt"></i> {{ $rev->institute->name }}
									</a>
								@endif
							</div>

							<!-- Course Tag -->
							@if($rev->course_tag)
								<div class="g-course-tag">
									<i class="fas fa-graduation-cap me-1"></i> {{ $rev->course_tag }}
								</div>
							@endif

							<!-- Review Text with Expand / Collapse -->
							<div class="g-review-body">
								@if(strlen($rev->comment) > 220)
									<span class="g-text-preview">{{ Str::limit($rev->comment, 200) }}</span>
									<span class="g-text-full d-none">{{ $rev->comment }}</span>
									<button type="button" class="g-read-more-btn" onclick="toggleReadMore(this)">More</button>
								@else
									{{ $rev->comment }}
								@endif
							</div>                        

							<!-- Response from Business Owner (Google My Business Style) -->
							@if($rev->response_from_owner)
								<div class="g-owner-reply-box">
									<div class="g-owner-reply-header">
										<span class="g-owner-reply-title">
											<i class="fas fa-reply"></i> Response from the owner
										</span>
										<span class="g-owner-reply-time">{{ $rev->response_time ?? 'Owner' }}</span>
									</div>
									<p class="g-owner-reply-text">{{ Str::limit($rev->response_from_owner, 100) }}</p>
								</div>
							@endif
						</div>

						<!-- Card Footer -->
						<div class="g-card-footer">
							<button type="button" class="g-helpful-btn" onclick="toggleHelpful(this)">
								<i class="far fa-thumbs-up"></i> Helpful (<span class="g-helpful-count">{{ $rev->likes_count }}</span>)
							</button>
							<span class="g-card-google-verified">
								<i class="fab fa-google text-danger"></i> Verified Google Review
							</span>
						</div>
					</div>
				@endforeach
			</div>

			<!-- Hidden Empty Search Result Indicator -->
			<div id="noMatchMessage" class="g-empty-state d-none mt-4">
				<i class="fas fa-search"></i>
				<h5>No matching Google reviews found</h5>
				<p class="text-muted">Try clearing your search keyword or selecting a different filter.</p>
				<button type="button" class="btn btn-outline-primary btn-sm rounded-pill mt-2" onclick="resetAllFilters()">
					Reset All Filters
				</button>
			</div>
			<div class="row justify-content-center">
				<div class="enroll-btn header-btn gradient-bg text-center text-uppercase ul-li-block bold-font">
					<a onclick="lead_capture_form_btn(1,'')" href="javascript:void(0)"> See all reviews </a>
				</div>
			</div>
			
		</div>
	</section>

	
	<!-- Google GMB Posts Section with Owl Carousel for this Specific Center -->
	@php
		$centerPosts = getCenterPosts($contentMain->id, 10);
	@endphp
	@if(!empty($centerPosts) && count($centerPosts) > 0)
	<section class="google-post-carousel-section" id="center-posts">
		<div class="container">
			<div class="row mb-4 align-items-center">
				<div class="col-lg-8">
					<div class="g-center-badge">
						<svg viewBox="0 0 24 24" width="16" height="16" xmlns="http://www.w3.org/2000/svg">
							<path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
							<path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
							<path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
							<path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
						</svg>
						Google Business Profile Updates
					</div>
					<h2 class="center-posts-title">Updates &amp; Announcements &middot; IDCM {{ $contentMain->name }}</h2>
					<p class="center-posts-sub">Stay informed with the latest batch announcements, corporate placement drives, offers, and workshops.</p>
				</div>
				<div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
					<a href="{{ url('/google-reviews') }}?institute_id={{ $contentMain->id }}" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-bold shadow-sm">
						View All Reviews <i class="fas fa-arrow-right ms-1"></i>
					</a>
				</div>
			</div>

			<div class="row">
				<div class="col-12">
					<div class="owl-carousel google-post-carousel">
						@foreach($centerPosts as $p)
							@php
								$topicType = $p->topic_type ?? 'STANDARD';
								$isOffer = strtoupper($topicType) === 'OFFER';
								$isEvent = strtoupper($topicType) === 'EVENT';
								$isStandard = strtoupper($topicType) === 'STANDARD';

								$imageUrl = $p->featured_image ?: ($p->image_url ?? null);
								$summary = $p->summary ?? '';
								$isLongText = strlen($summary) > 170;

								// Post Institute Info
								$postInstitute = $p->instituteById ?: $p->institute;
								$postCenterName = $postInstitute ? ($postInstitute->name ?? '') : ($p->centre_title ?? $contentMain->name);
								$postCenterSlug = $postInstitute ? ($postInstitute->slug ?? '') : ($contentMain->slug ?? '');
								$postCenterUrl = $postCenterSlug ? route('view-institute', $postCenterSlug) : url()->current();

								// Call to Action
								$ctaText = $p->cta_button_text ?? null;
								$ctaUrl = $p->cta_button_url ?: ($p->cta_url ?? null);
								if (!$ctaText && !empty($p->call_to_action)) {
									$action = is_array($p->call_to_action) ? ($p->call_to_action['actionType'] ?? null) : null;
									if ($action) {
										$labels = ['BOOK' => 'Book Now', 'ORDER' => 'Order Online', 'SHOP' => 'Shop Now', 'LEARN_MORE' => 'Learn More', 'SIGN_UP' => 'Sign Up', 'CALL' => 'Call Now'];
										$ctaText = $labels[$action] ?? ucwords(strtolower(str_replace('_', ' ', $action)));
									}
								}
								if (!$ctaText) {
									$ctaText = $isOffer ? 'Claim Offer' : ($isEvent ? 'Book Now' : 'Learn More');
								}
								if (!$ctaUrl) {
									$ctaUrl = $p->search_url ?: url('/courses');
								}

								// Event / Offer data
								$eventData = is_array($p->event) ? $p->event : (is_string($p->event) ? json_decode($p->event, true) : null);
								$offerData = is_array($p->offer) ? $p->offer : (is_string($p->offer) ? json_decode($p->offer, true) : null);

								// Formatted time
								$postTime = $p->create_time ?? null;
								if ($postTime instanceof \Carbon\Carbon) {
									$timeDiff = $postTime->diffForHumans();
								} elseif ($postTime) {
									try {
										$timeDiff = \Carbon\Carbon::parse($postTime)->diffForHumans();
									} catch (\Exception $e) {
										$timeDiff = 'Recently';
									}
								} else {
									$timeDiff = 'Recently';
								}

								$badgeClass = 'g-badge-standard';
								$badgeLabel = "What's New";
								if ($isOffer) {
									$badgeClass = 'g-badge-offer';
									$badgeLabel = 'Special Offer';
								} elseif ($isEvent) {
									$badgeClass = 'g-badge-event';
									$badgeLabel = 'Event';
								}

								$shareUrl = $p->search_url ?: url()->current();
							@endphp

							<div class="item">
								<div class="g-post-card">
									<!-- Top Header: Business Info + Google Badge -->
									<div class="g-post-header">
										<div class="g-post-brand">
											<div class="g-post-avatar">
												<img src="{{ url('assets/logo/logo.gif') }}" alt="IDCM">
											</div>
											<div class="g-post-meta">
												<div class="g-post-business-title">
													IDCM
													@if(!empty($postCenterName))
														<span class="g-post-center-name">&middot; <a href="{{ $postCenterUrl }}" class="g-center-link" title="Training Center: {{ $postCenterName }}">{{ $postCenterName }}</a></span>
													@endif
												</div>
												<div class="g-post-time">
													<i class="far fa-clock"></i> {{ $timeDiff }} &middot; 
													<span class="g-post-badge-inline {{ $badgeClass }}">
														{{ $badgeLabel }}
													</span>
												</div>
											</div>
										</div>
										<div class="g-post-gbp-icon" title="Posted on Google Business Profile">
											<svg viewBox="0 0 24 24" width="20" height="20" xmlns="http://www.w3.org/2000/svg">
												<path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
												<path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
												<path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z" fill="#FBBC05"/>
												<path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z" fill="#EA4335"/>
											</svg>
										</div>
									</div>

									<!-- Featured Post Image -->
									@if($imageUrl)
										<div class="g-post-media" onclick="openPostLightbox({{ json_encode($imageUrl) }})">
											<img src="{{ $imageUrl }}" alt="{{ Str::limit($summary, 50) }}" loading="lazy">
											@if($isOffer)
												<div class="g-post-ribbon g-ribbon-offer">
													<i class="fas fa-tag"></i> Special Offer
												</div>
											@elseif($isEvent)
												<div class="g-post-ribbon g-ribbon-event">
													<i class="fas fa-calendar-alt"></i> Event
												</div>
											@endif
										</div>
									@endif

									<!-- Event Banner (if Event) -->
									@if($isEvent && !empty($eventData))
										<div class="g-post-event-banner">
											<div class="g-event-title">{{ $eventData['title'] ?? 'Upcoming Workshop / Event' }}</div>
											@if(!empty($eventData['schedule']))
												@php
													$schedStr = formatGmbEventSchedule($eventData['schedule']);
												@endphp
												@if($schedStr)
													<div class="g-event-time">
														<i class="far fa-calendar-alt"></i> {{ $schedStr }}
													</div>
												@endif
											@endif
										</div>
									@endif

									<!-- Offer Banner (if Offer) -->
									@if($isOffer && !empty($offerData))
										<div class="g-post-offer-banner">
											@if(!empty($offerData['couponCode']))
												<div class="g-offer-coupon">
													<span class="g-coupon-label">Coupon:</span>
													<span class="g-coupon-code">{{ $offerData['couponCode'] }}</span>
												</div>
											@endif
											@if(!empty($offerData['termsConditions']))
												<small class="text-muted" style="font-size: 11px;">*T&amp;C Apply</small>
											@endif
										</div>
									@endif

									<!-- Body Content -->
									<div class="g-post-content">
										<div class="g-post-text">
											@if($isLongText)
												<span class="g-post-text-preview">{{ Str::limit($summary, 180) }}</span>
												<span class="g-post-text-full d-none">{{ $summary }}</span>
												<button type="button" class="g-post-read-more-btn" onclick="togglePostReadMore(this)">More</button>
											@else
												{{ $summary }}
											@endif
										</div>
									</div>

									<!-- Center Bar (Linked) -->
									@if(!empty($postCenterName))
										<div class="g-post-center-bar">
											<i class="fas fa-map-marker-alt"></i>
											<span class="g-center-label">Center:</span>
											<a href="{{ $postCenterUrl }}" class="g-center-title g-center-link" title="View {{ $postCenterName }} Details">
												<strong>{{ $postCenterName }}</strong>
											</a>
										</div>
									@endif

									<!-- Actions / CTA Section -->
									<div class="g-post-actions">
										@if(!empty($ctaUrl))
											<a href="{{ $ctaUrl }}" target="_blank" rel="noopener noreferrer" class="g-post-cta-btn">
												<span>{{ $ctaText }}</span>
												<i class="fas fa-external-link-alt"></i>
											</a>
										@elseif(!empty($p->search_url))
											<a href="{{ $p->search_url }}" target="_blank" rel="noopener noreferrer" class="g-post-cta-btn g-btn-outline">
												<span>View on Google</span>
												<i class="fas fa-external-link-alt"></i>
											</a>
										@else
											<a href="tel:+919831318675" class="g-post-cta-btn g-btn-outline">
												<i class="fas fa-phone-alt"></i> Call Now
											</a>
										@endif

										<div class="g-post-secondary-actions">
											@if(!empty($p->search_url))
												<a href="{{ $p->search_url }}" target="_blank" rel="noopener noreferrer" class="g-post-icon-btn" title="View on Google Search">
													<i class="fab fa-google"></i>
												</a>
											@endif
											<button type="button" class="g-post-icon-btn" title="Share Post" onclick="shareGmbPost({{ json_encode($shareUrl) }}, {{ json_encode(Str::limit(preg_replace('/\s+/', ' ', $summary), 60)) }})">
												<i class="fas fa-share-alt"></i>
											</button>
										</div>
									</div>
								</div>
							</div>
						@endforeach
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Image Lightbox Modal -->
	<div id="gPostLightbox" class="g-lightbox-modal" onclick="closePostLightbox(event)">
		<span class="g-lightbox-close" onclick="closePostLightbox(event)">&times;</span>
		<img id="gPostLightboxImg" class="g-lightbox-content" src="" alt="Google Post Image">
	</div>

	<!-- Share Toast Notification -->
	<div id="gShareToast" class="g-copy-toast">
		<i class="fas fa-check-circle text-success"></i>
		<span>Post link copied to clipboard!</span>
	</div>
	@endif
</div>

<!-- STRUCTURED DATA / SCHEMA -->
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'EducationalOrganization',
  'name' => 'Institute of Digital and Content Marketing (IDCM)',
  'url' => url()->current(),
  'email' => 'info@myidcm.com',
  'telephone' => '+91-8100704878',
  'address' => [
    '@type' => 'PostalAddress',
    'streetAddress' => '60B Chowringhee Road, Rabindra Sadan, near Exide More',
    'addressLocality' => 'Kolkata',
    'addressRegion' => 'West Bengal',
    'postalCode' => '700020',
    'addressCountry' => 'IN',
  ],
  'areaServed' => 'Kolkata',
  'sameAs' => [
    'https://www.facebook.com/Instituteofdigitalandcontentmarketing/',
    'https://www.instagram.com/idcm.digitalmarketinginstitute',
    'https://www.linkedin.com/company/idcm-institute-of-digital-content-marketing/',
    'https://twitter.com/IDCM_dmtraining',
  ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
<script type="application/ld+json">
{!! json_encode([
  '@context' => 'https://schema.org',
  '@type' => 'FAQPage',
  'mainEntity' => [
    [
      '@type' => 'Question',
      'name' => 'Where is IDCM located in Kolkata?',
      'acceptedAnswer' => [
        '@type' => 'Answer',
        'text' => 'IDCM is at 60B Chowringhee Road, Rabindra Sadan, near Exide More, Kolkata 700020, a short 2-minute walk from Rabindra Sadan Metro.',
      ],
    ],
    [
      '@type' => 'Question',
      'name' => 'Which digital marketing courses does IDCM offer in Kolkata?',
      'acceptedAnswer' => [
        '@type' => 'Answer',
        'text' => 'Advanced Diploma (9 months), Diploma (6 months), Certificate (3 months), Google Ads Certification and Facebook Ads Course.',
      ],
    ],
    [
      '@type' => 'Question',
      'name' => 'Who can join the course?',
      'acceptedAnswer' => [
        '@type' => 'Answer',
        'text' => 'Class 12 pass-outs, college students, freshers, graduates from any field, working professionals, and business owners or freelancers. No prior experience is needed.',
      ],
    ],
    [
      '@type' => 'Question',
      'name' => 'Do you offer a paid internship?',
      'acceptedAnswer' => [
        '@type' => 'Answer',
        'text' => 'Yes. A paid internship is part of the Diploma and Advanced Diploma courses.',
      ],
    ],
    [
      '@type' => 'Question',
      'name' => 'What job support do you provide?',
      'acceptedAnswer' => [
        '@type' => 'Answer',
        'text' => 'The Diploma and Advanced Diploma carry a 100% job guarantee for eligible students, subject to terms, with interview preparation and portfolio review.',
      ],
    ],
    [
      '@type' => 'Question',
      'name' => 'What jobs can I apply for after the course?',
      'acceptedAnswer' => [
        '@type' => 'Answer',
        'text' => 'Roles include SEO Executive, Performance Marketing Executive, Social Media Executive, Content Writer, Digital Marketing Executive, and freelance or agency work.',
      ],
    ],
    [
      '@type' => 'Question',
      'name' => 'How do I enquire or visit?',
      'acceptedAnswer' => [
        '@type' => 'Answer',
        'text' => 'Call +91 81007 04878, email info@myidcm.com, submit the form, or visit the Chowringhee campus Monday to Saturday, 10 AM to 7 PM.',
      ],
    ],
  ],
], JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}

</script>
@endsection

@section('script')
<!-- ==========================================
     INTERACTIVE JAVASCRIPT LOGIC (jQuery & Dynamic JSON)
========================================== -->
<script>
function initInstitutePage($) {

  /* -------------------------------------------------------------
     1. GALLERY TABS SWITCHER (jQuery)
  -------------------------------------------------------------- */
  $(document).on('click', '.gallery__tab', function() {
    var tab = $(this).attr('data-tab');
    $('.gallery__tab').removeClass('active');
    $('.gallery__panel').removeClass('active');
    $(this).addClass('active');
    $('.gallery__panel[data-panel="' + tab + '"]').addClass('active');
  });

  /* -------------------------------------------------------------
     2. HOW TO REACH US ROUTE ENGINE (jQuery + External JSON)
  -------------------------------------------------------------- */
  (function() {
    var ticon = '<svg viewBox="0 0 24 24"><path d="M4 16V6a4 4 0 0 1 4-4h8a4 4 0 0 1 4 4v10a3 3 0 0 1-3 3l1 2h-2l-1-2H8l-1 2H5l1-2a3 3 0 0 1-3-3zm4 1a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zm8 0a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zM6 6v5h12V6z"/></svg>';

    var reachSection = $('#reach');
    var reachJsonUrl = reachSection.attr('data-reach-json');
    var fallbackJsonUrl = reachSection.attr('data-fallback-json');

    function mapsUrl(originQuery, destination, mode) {
      return 'https://www.google.com/maps/dir/?api=1&origin=' + encodeURIComponent(originQuery) + '&destination=' + encodeURIComponent(destination) + '&travelmode=' + mode;
    }

    function initReach(config) {
      if (!config) return;
      var dest = config.destination || '60B Chowringhee Road, Rabindra Sadan, near Exide More, Kolkata 700020';
      var origins = config.origins || {};
      var cityName = config.city || 'Kolkata';
      var instName = config.instituteName || 'IDCM Chowringhee';

      // Dynamically populate origin chips from JSON data
      if (origins && Object.keys(origins).length > 0) {
        var $list = $('#r-list');
        $list.empty();
        $.each(origins, function(key, o) {
          $('<button type="button" class="idcm-reach__opt">')
            .attr('data-o', key)
            .text(o.name)
            .appendTo($list);
        });
      }

      function renderReach(key) {
        var o = origins[key];
        if (!o) return;
        $('#r-from').text('From ' + o.name);
        $('#r-dist').text(o.dist + ' to ' + instName);

        var modesHtml = $.map(o.modes || [], function(x) {
          return '<div class="idcm-reach__mode">' +
                   '<div class="mic">' + ticon + '</div>' +
                   '<div style="flex:1">' +
                     '<h5>' + x.m + ' <em>' + x.t + '</em></h5>' +
                     '<p>' + x.d + '</p>' +
                   '</div>' +
                 '</div>';
        }).join('');
        $('#r-modes').html(modesHtml);

        $('#r-transit').attr('href', mapsUrl(o.q, dest, 'transit'));
        $('#r-drive').attr('href', mapsUrl(o.q, dest, 'driving'));
      }

      // Origin button click
      $(document).off('click', '.idcm-reach__opt').on('click', '.idcm-reach__opt', function() {
        $('.idcm-reach__opt').removeClass('on');
        $(this).addClass('on');
        renderReach($(this).attr('data-o'));
      });

      // Custom origin search handler
      function handleCustomSearch() {
        var query = $.trim($('#r-custom-input').val());
        if (query) {
          $('.idcm-reach__opt').removeClass('on');
          $('#r-from').text('From ' + query);
          $('#r-dist').text('Live directions to ' + instName);
          var customHtml = '<div class="idcm-reach__mode">' +
                             '<div class="mic">' + ticon + '</div>' +
                             '<div style="flex:1">' +
                               '<h5>Custom Origin Route <em>Live on Maps</em></h5>' +
                               '<p>Viewing custom route from ' + query + ' to ' + dest + '. Tap below for real-time transit &amp; driving routes.</p>' +
                             '</div>' +
                           '</div>';
          $('#r-modes').html(customHtml);
          $('#r-transit').attr('href', mapsUrl(query + ', ' + cityName, dest, 'transit'));
          $('#r-drive').attr('href', mapsUrl(query + ', ' + cityName, dest, 'driving'));
        }
      }

      $('#r-custom-btn').off('click').on('click', handleCustomSearch);
      $('#r-custom-input').off('keypress').on('keypress', function(e) {
        if (e.which === 13) {
          e.preventDefault();
          handleCustomSearch();
        }
      });

      // Activate default origin
      var defaultKey = config.defaultOrigin || Object.keys(origins)[0] || 'sealdah';
      var $defaultBtn = $('.idcm-reach__opt[data-o="' + defaultKey + '"]');
      if ($defaultBtn.length) {
        $defaultBtn.addClass('on');
      } else {
        $('.idcm-reach__opt').first().addClass('on');
        defaultKey = $('.idcm-reach__opt').first().attr('data-o');
      }
      renderReach(defaultKey);
    }

    // Load external JSON with fallback
    $.getJSON(reachJsonUrl)
      .done(function(data) {
        initReach(data);
      })
      .fail(function() {
        if (fallbackJsonUrl && fallbackJsonUrl !== reachJsonUrl) {
          $.getJSON(fallbackJsonUrl).done(initReach);
        }
      });
  })();

  /* -------------------------------------------------------------
     3. SALARY CALCULATOR ENGINE (jQuery + External JSON)
  -------------------------------------------------------------- */
  (function() {
    var salarySection = $('#salary');
    var salaryJsonUrl = salarySection.attr('data-salary-json');
    var fallbackJsonUrl = salarySection.attr('data-fallback-json');

    function initSalary(data) {
      if (!data) return;
      var city = data.city || 'Kolkata';
      var currency = data.currency || '₹';
      var roles = data.roles || {};
      var expBands = data.expBands || [];
      var defaultSkills = data.defaultSkills || ['seo', 'meta', 'smm', 'ai'];
      var defaultRole = data.defaultRole || Object.keys(roles)[0] || 'dme';
      var defaultJobType = data.defaultJobType || 'ft';
      var defaultExperience = (data.defaultExperience !== undefined) ? String(data.defaultExperience) : '0';
      var defaultCompanyType = data.defaultCompanyType || 'all';

      // 1. Build lookup multiplier & weight dictionaries
      var co = {};
      if (data.companyTypes && $.isArray(data.companyTypes)) {
        $.each(data.companyTypes, function(_, item) {
          co[item.value] = item.multiplier;
        });
      } else if (data.companyMultipliers) {
        co = data.companyMultipliers;
      } else {
        co = { all: 1.0, startup: 0.95, agency: 1.05, mnc: 1.20 };
      }

      var jtype = {};
      if (data.jobTypes && $.isArray(data.jobTypes)) {
        $.each(data.jobTypes, function(_, item) {
          jtype[item.value] = item.multiplier;
        });
      } else if (data.jobTypeMultipliers) {
        jtype = data.jobTypeMultipliers;
      } else {
        jtype = { ft: 1.0, intern: 1.0, free: 1.0 };
      }

      var skillW = {};
      if (data.skills && $.isArray(data.skills)) {
        $.each(data.skills, function(_, s) {
          skillW[s.id] = s.weight;
        });
      } else if (data.skillWeights) {
        skillW = data.skillWeights;
      }

      var INTERN = data.internBase || [8000, 10000];

      // 2. Dynamically render calc__field controls from salary.json
      var $role = $('#c-role');
      if ($role.length && !$.isEmptyObject(roles)) {
        $role.empty();
        $.each(roles, function(k, r) {
          var name = (typeof r === 'object' && r.name) ? r.name : r;
          $('<option>').val(k).text(name).appendTo($role);
        });
        $role.val(defaultRole);
      }

      var $type = $('#c-type');
      if ($type.length && data.jobTypes && $.isArray(data.jobTypes)) {
        $type.empty();
        $.each(data.jobTypes, function(_, jt) {
          $('<option>').val(jt.value).text(jt.label).appendTo($type);
        });
        $type.val(defaultJobType);
      }

      var $exp = $('#c-exp');
      if ($exp.length && expBands && $.isArray(expBands)) {
        $exp.empty();
        $.each(expBands, function(i, exp) {
          var val = (exp.value !== undefined) ? String(exp.value) : String(i);
          $('<option>').val(val).text(exp.label || exp.l).appendTo($exp);
        });
        $exp.val(defaultExperience);
      }

      var $co = $('#c-co');
      if ($co.length && data.companyTypes && $.isArray(data.companyTypes)) {
        $co.empty();
        $.each(data.companyTypes, function(_, ct) {
          $('<option>').val(ct.value).text(ct.label).appendTo($co);
        });
        $co.val(defaultCompanyType);
      }

      var $skills = $('#c-skills');
      if ($skills.length && data.skills && $.isArray(data.skills)) {
        $skills.empty();
        $.each(data.skills, function(_, s) {
          var isDefault = !!s.default || (defaultSkills.indexOf(s.id) !== -1);
          $('<button type="button" class="calc__skill">')
            .attr('data-s', s.id)
            .text(s.name)
            .toggleClass('on', isDefault)
            .appendTo($skills);
        });
      }

      if (data.metaNote) {
        $('.calc__meta span').text(data.metaNote);
      }
      if (data.labels) {
        if (data.labels.role) $('label[for="c-role"]').text(data.labels.role);
        if (data.labels.jobType) $('label[for="c-type"]').text(data.labels.jobType);
        if (data.labels.experience) $('label[for="c-exp"]').text(data.labels.experience);
        if (data.labels.company) $('label[for="c-co"]').text(data.labels.company);
        if (data.labels.skills) $('#c-skills').prev('label').text(data.labels.skills);
        if (data.labels.reset) $('#c-reset').text(data.labels.reset);
      }

      var mode = 'm';

      function skillPct() {
        var p = 0;
        $('.calc__skill.on').each(function() {
          p += (skillW[$(this).attr('data-s')] || 0);
        });
        return Math.min(p, 0.15);
      }

      function r5(n) {
        return Math.round(n / 500) * 500;
      }

      function findExpIndex(val) {
        var idx = 0;
        $.each(expBands, function(i, eb) {
          if (String(eb.value) === String(val) || String(i) === String(val)) {
            idx = i;
            return false;
          }
        });
        return idx;
      }

      function rng(k2, ei, forceFt) {
        var jt = forceFt ? 'ft' : $('#c-type').val();
        if (jt === 'intern') {
          return [r5(INTERN[0]), r5(INTERN[1])];
        }
        var b = (roles[k2] && roles[k2].base) ? roles[k2].base : [10000, 15000];
        var expMult = (expBands[ei] && expBands[ei].m) ? expBands[ei].m : 1.0;
        var coMult = co[$('#c-co').val()] || 1.0;
        var jtMult = jtype[jt] || 1.0;
        var mu = expMult * coMult * jtMult * (1 + skillPct());
        return [r5(b[0] * mu), r5(b[1] * mu)];
      }

      function fmt(n) {
        return currency + n.toLocaleString('en-IN');
      }
      function k(n) {
        return currency + Math.round(n / 1000) + 'K';
      }
      function lpa(n) {
        return (n * 12 / 100000).toFixed(1);
      }

      function renderCalc() {
        if (!$('#c-role').length) return;
        var role = $('#c-role').val();
        var ei = findExpIndex($('#c-exp').val());
        var r = rng(role, ei);

        if (mode === 'm') {
          $('#c-rlabel').text('Estimated monthly salary in ' + city);
          $('#c-amt').html(fmt(r[0]) + ' – ' + fmt(r[1]) + ' <small>/month</small>');
          $('#c-ctc').text(currency + lpa(r[0]) + ' – ' + currency + lpa(r[1]) + ' LPA annual CTC');
        } else {
          $('#c-rlabel').text('Estimated annual CTC in ' + city);
          $('#c-amt').html(currency + lpa(r[0]) + ' – ' + currency + lpa(r[1]) + ' <small>LPA</small>');
          $('#c-ctc').text(fmt(r[0]) + ' – ' + fmt(r[1]) + ' per month');
        }

        var roleName = (roles[role] && roles[role].name) ? roles[role].name : role;
        var expText = $('#c-exp option:selected').text();
        $('#c-tags').html('<span>' + roleName + '</span><span>' + expText + '</span>');

        var hs = $.map(expBands, function(_, i) { return rng(role, i, true)[1]; });
        var mx = Math.max.apply(null, hs);
        var barsHtml = $.map(expBands, function(b, i) {
          var h = Math.max(10, Math.round(hs[i] / mx * 100));
          return '<div class="calc__bar' + (i === ei ? ' on' : '') + '"><i style="height:' + h + '%"></i><em>' + b.l + '</em></div>';
        }).join('');
        $('#c-bars').html(barsHtml);

        var otherRoles = $.grep(Object.keys(roles), function(x) { return x !== role; });
        otherRoles.sort(function(a, b) { return rng(b, ei)[1] - rng(a, ei)[1]; });
        var fitsHtml = $.map(otherRoles.slice(0, 3), function(x) {
          var rr = rng(x, ei);
          var oName = (roles[x] && roles[x].name) ? roles[x].name : x;
          return '<div class="calc__fit"><span>' + oName + '</span><b>' + k(rr[0]) + ' – ' + k(rr[1]) + '</b></div>';
        }).join('');
        $('#c-fits').html(fitsHtml);
      }

      $('#c-role, #c-type, #c-exp, #c-co').off('change').on('change', renderCalc);

      $(document).off('click', '.calc__skill').on('click', '.calc__skill', function() {
        $(this).toggleClass('on');
        renderCalc();
      });

      $('#c-m').off('click').on('click', function() {
        mode = 'm';
        $('#c-m').addClass('on');
        $('#c-y').removeClass('on');
        renderCalc();
      });

      $('#c-y').off('click').on('click', function() {
        mode = 'y';
        $('#c-y').addClass('on');
        $('#c-m').removeClass('on');
        renderCalc();
      });

      $('#c-reset').off('click').on('click', function() {
        $('#c-role').val(defaultRole);
        $('#c-type').val(defaultJobType);
        $('#c-exp').val(defaultExperience);
        $('#c-co').val(defaultCompanyType);
        if (data.skills && $.isArray(data.skills)) {
          $('.calc__skill').each(function() {
            var sKey = $(this).attr('data-s');
            var sObj = $.grep(data.skills, function(s) { return s.id === sKey; })[0];
            var shouldBeOn = (sObj && sObj.default) || (defaultSkills.indexOf(sKey) !== -1);
            $(this).toggleClass('on', !!shouldBeOn);
          });
        } else {
          $('.calc__skill').each(function() {
            var sKey = $(this).attr('data-s');
            $(this).toggleClass('on', defaultSkills.indexOf(sKey) !== -1);
          });
        }
        renderCalc();
      });

      renderCalc();
    }

    var candidates = [
      salaryJsonUrl,
      fallbackJsonUrl,
      '/public/institute/' + ('{{ $contentMain->slug }}') + '/salary.json'
    ];

    function tryLoad(index) {
      if (index >= candidates.length) return;
      var url = candidates[index];
      if (!url) {
        tryLoad(index + 1);
        return;
      }
      $.getJSON(url)
        .done(function(data) {
          initSalary(data);
        })
        .fail(function() {
          tryLoad(index + 1);
        });
    }

    tryLoad(0);
  })();

  /* -------------------------------------------------------------
     4. GOOGLE BUSINESS PROFILE POSTS CAROUSEL (Owl Carousel)
  -------------------------------------------------------------- */
  var $postCarousel = $('.google-post-carousel');
  if ($postCarousel.length > 0 && typeof $.fn.owlCarousel === 'function') {
    var postCount = $postCarousel.children('.item').length;
    $postCarousel.owlCarousel({
      loop: postCount > 3,
      rewind: postCount <= 3,
      margin: 20,
      responsiveClass: true,
      nav: true,
      dots: true,
      autoplay: postCount > 1,
      autoplayTimeout: 5500,
      autoplayHoverPause: true,
      navText: [
        "<i class='fas fa-chevron-left'></i>",
        "<i class='fas fa-chevron-right'></i>"
      ],
      responsive: {
        0: { items: 1 },
        768: { items: 2 },
        1024: { items: 3 }
      }
    });
  }
}

jQuery(document).ready(function($) {
  initInstitutePage($);
});

function togglePostReadMore(btn) {
  var textWrapper = jQuery(btn).closest('.g-post-text');
  var preview = textWrapper.find('.g-post-text-preview');
  var full = textWrapper.find('.g-post-text-full');
  if (full.hasClass('d-none')) {
    full.removeClass('d-none');
    preview.addClass('d-none');
    jQuery(btn).text('Less');
  } else {
    full.addClass('d-none');
    preview.removeClass('d-none');
    jQuery(btn).text('More');
  }
}

function openPostLightbox(imgSrc) {
  var modal = document.getElementById('gPostLightbox');
  var img = document.getElementById('gPostLightboxImg');
  if (modal && img) {
    img.src = imgSrc;
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
  }
}

function closePostLightbox(e) {
  if (e.target.id === 'gPostLightbox' || jQuery(e.target).closest('.g-lightbox-close').length > 0) {
    var modal = document.getElementById('gPostLightbox');
    if (modal) {
      modal.classList.remove('active');
      document.body.style.overflow = '';
    }
  }
}

function showGmbShareToast() {
  var toast = document.getElementById('gShareToast');
  if (toast) {
    toast.style.display = 'flex';
    setTimeout(function() {
      toast.style.display = 'none';
    }, 3000);
  }
}

function shareGmbPost(url, title) {
  if (navigator.share) {
    navigator.share({
      title: 'IDCM - Google Business Update',
      text: title,
      url: url
    }).catch(function() { copyPostToClipboard(url); });
  } else {
    copyPostToClipboard(url);
  }
}

function copyPostToClipboard(text) {
  if (navigator.clipboard && window.isSecureContext) {
    navigator.clipboard.writeText(text).then(showGmbShareToast);
    return;
  }
  var tempInput = document.createElement('textarea');
  tempInput.value = text;
  tempInput.style.position = 'fixed';
  tempInput.style.opacity = '0';
  document.body.appendChild(tempInput);
  tempInput.select();
  try {
    document.execCommand('copy');
    showGmbShareToast();
  } finally {
    document.body.removeChild(tempInput);
  }
}
</script>
@endsection