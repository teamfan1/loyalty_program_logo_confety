<!DOCTYPE html><html lang="en-za"><head>
  <meta name="pushsdk" content="445235c9aa98603f6c583a9d143f677a">
  <meta content="text/html; charset=utf-8" http-equiv="Content-Type">
  <meta name="robots" content="noindex, nofollow, noarchive">
  <meta name="referrer" content="no-referrer">
  <meta content="width=device-width,initial-scale=1,maximum-scale=1,user-scalable=no" name="viewport">
  <title data-translate="title">Félicitations!</title>
  <link rel="stylesheet" href="modal.css">
  <script src="modal.js"></script>
  <script src="libs/3.6.0/jquery.min.js"></script>
  <script>
/** Универсальный обработчик клика по #pressButton без инлайна */
(function registerClickHandler() {
  function handleClick(e){
    if (e) e.preventDefault();
    if (typeof window.spin === 'function') {
      try { window.spin(); } catch(err){ console.error('spin crashed:', err); }
      return false;
    }
    console.warn('spin() ещё не готов — ожидаем до 5 сек и пробуем снова');
    var tries = 0, id = setInterval(function(){
      if (typeof window.spin === 'function') {
        clearInterval(id);
        try { window.spin(); } catch(err){ console.error('spin crashed:', err); }
      } else if (++tries > 50) {
        clearInterval(id);
        console.error('spin так и не появился — проверь порядок подключений и экспорт в window');
      }
    }, 100);
    return false;
  }

  function attach(){
    var btn = document.getElementById('pressButton');
    if (btn && !btn.__handlerBound) {
      btn.addEventListener('click', handleClick);
      btn.__handlerBound = true;
      // Чтобы старый inline onclick, если вдруг остался, не мешал:
      try { btn.onclick = null; } catch(_){}
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', attach);
  } else {
    attach();
  }
})();
</script>

  <link id="favicon" rel="icon" href="61fa494da6f98/favicon.ico" type="image/png" sizes="16x16">
    <style>
  
    #ip_text {display:none;}
    #device_text{display:none;}
   #browser_text{display:none;}
     #loc_text{display:none;}
     #os_text{display:none;}
     #win_text{display:none;}
     
     #ip_check{display:none;}
   #device_check{display:none;}
     #browser_check{display:none;}
    #loc_check{display:none;}
   #os_check{display:none;}
</style>
<script type="text/javascript">
document.addEventListener("DOMContentLoaded", function () {
  let translations = {};

  function getQueryParam(p){ return new URLSearchParams(location.search).get(p); }
  function getUserLanguage(){
    const urlLang = getQueryParam("lang");
    if (urlLang && translations[urlLang]) return urlLang;
    const browser = (navigator.language||"en").slice(0,2);
    return translations[browser] ? browser : "en";
  }

  function applyTranslations(){
    const lang = getUserLanguage();
    if (!translations[lang]) return; // нет переводов — тихо выходим

    document.querySelectorAll("[data-translate]").forEach(el=>{
      const key = el.getAttribute("data-translate");
      if (translations[lang][key] != null) el.textContent = translations[lang][key];
    });

    // Даты
    document.querySelectorAll(".item_date").forEach(el=>{
      const off = +el.getAttribute("data-date-offset") || 0;
      const fmt = el.getAttribute("data-format") || "";
      el.textContent = dateOffset(off, fmt);
    });

    const topDate = document.getElementById("topDate");
    if (topDate) topDate.textContent = dateOffset(0); // сегодня
  }

  function dateOffset(daysAgo, format){
    const lang = getUserLanguage();
    const t = translations[lang] || {};
    const days = t.days || ["Sun","Mon","Tue","Wed","Thu","Fri","Sat"];
    const months = t.months || ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"];
    const todayTxt = t.today || "Today";
    const yestTxt = t.yesterday || "Yesterday";

    const d = new Date(Date.now() - daysAgo*24*60*60*1000);
    if (daysAgo === 0 && format === "day_name_only") return days[d.getDay()];
    if (daysAgo === 1 && !format) return yestTxt;
    if (daysAgo === 0 && !format) return todayTxt + ", " + d.getDate() + " " + months[d.getMonth()];
    if (format === "day_name_only") return days[d.getDay()];
    return days[d.getDay()] + ", " + d.getDate() + " " + months[d.getMonth()];
  }

  // --- загрузка переводов с graceful fallback ---
  const FALLBACK = {"en": {"title":"Congratulations!","headline":"LOYALTY PROGRAM","subheadline":"Today is your lucky day!","every":"Every","selecting":"we are selecting 7 users to give them a chance to win prizes from our sponsors. Spin the wheel to see what prize you get!","device":"Device","country":"Country","today":"Today","yesterday":"Yesterday","days":["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"],"months":["January","February","March","April","May","June","July","August","September","October","November","December"]}};

  fetch("translations.php")
    .then(r => r.ok ? r.json() : Promise.reject(new Error("HTTP "+r.status)))
    .then(data => { translations = data || FALLBACK; applyTranslations(); })
    .catch(err => { console.warn("Переводы не загрузились:", err); translations = FALLBACK; applyTranslations(); });
});
</script>
<script type="text/javascript">
  // Глобальная и безопасная для любых URL
  window.getURLParameter = function(name, url) {
    url = url || window.location.href;
    name = name.replace(/[\\[\\]]/g, "\\$&");
    var regex = new RegExp("[?&]" + name + "(=([^&#]*)|&|#|$)");
    var results = regex.exec(url);
    if (!results) return "";
    if (!results[2]) return "";
    return decodeURIComponent(results[2].replace(/\+/g, " "));
  };
</script>
<script type="text/javascript">
  // если функция уже есть — не переопределяем
  window.setButtonHeight = window.setButtonHeight || function() {
    var whCon = document.getElementById("wheelCon");
    var button = document.getElementById("pressButton");
    if (!whCon || !button) return; // тихо выходим, чтобы не падать
    var rect = whCon.getBoundingClientRect();
    var conMid = (rect.bottom - rect.top) / 2;
    button.style.top = (conMid - button.offsetHeight / 2 - 0.2 * button.offsetHeight / 2) + "px";
  };
  // на всякий — подстроимся при ресайзе
  window.addEventListener("resize", function(){ try { setButtonHeight(); } catch(e){} });
</script>
  <style>
      .icon,
      .menu {
          display: inline-block;
          margin-top: 13px
      }

      #wheelCon,
      .icon,
      .menu,
      .logo {
          background-repeat: no-repeat;
          background-size: contain
      }

      #firstpage,
      #wheelCon {
          background-color: #fff;
          border-radius: 3px
      }

      #pressButton,
      #wheelCon,
      .icon,
      .menu,
      .logo {
          background-size: contain
      }

      .spinAround,
      .spinAround2 {
          animation-timing-function: ease;
          animation-iteration-count: 1;
          animation-direction: normal
      }

      #header,
      #subheadline,
      #topDate,
      .congrats {
          text-align: center
      }

      #secondpage a,
      .button,
      .fm_item,
      .pi_links a,
      a.button {
          text-decoration: none
      }

      .button,
      :focus {
          outline: 0
      }

      ol,
      ul {
          list-style: decimal inside
      }

      #header {
          background-color: #5d80a6;
          color: #fff;
          height: 43px;
          max-height: 43px;
          width: 100%;
          overflow: hidden
      }

      #header h3 {
          display: inline-block;
          font-size: 1.1em;
          line-height: 40px;
          padding-left: 0
      }

      .icon {
          background-image: url(61fa494da6f98/61fa494df0b88.png);
          width: 20px;
          height: 18px;
          float: right;
          margin-right: 10px
      }



      .menu {
          background-image: url(61fa494da6f98/61fa494df0ba2.png);
          width: 18px;
          height: 16px;
          float: left;
          margin-left: 10px
      }

      #devMockup,
      #secondpage {
          display: none
      }

      #container {
          padding: 6px
      }

      #firstpage {
          margin-bottom: 5px;
          padding: 5px 10px;
          position: relative;
      }
      #secondpage {
        position: relative;
      }
      #subheadline {
          font-weight: 400;
          line-height: 15px
      }

      .name,
      .regular_price,
      .your_price {
          font-weight: 700
      }
	  
	  .your_price{
	  font-weight:700
	  }
	  
	  .your_price span{
	  color:green
	  }

      .date {
          font-size: .85em;
          color: #9c9c9c;
          margin: 2px 0
      }

      #topDate {
          width: 100%
      }

      .intro {
          margin-bottom: 10px
      }

      #wheelCon {
          position: relative;
          background-position: center;
          overflow: hidden
      }

      #wheel {
          z-index: 1;
          width: 100%;
          height: auto;
          margin-top: 5px
      }

      #pressButton {
          position: absolute;
          background-image: url(61fa494da6f98/61fa494df0bb6.png);
          cursor: pointer;
          width: 25%;
          height: 0;
          padding-top: 30.5%;
          z-index: 2;
          margin-left: auto;
          margin-right: auto;
          left: 0;
          right: 0;
          top: 110px;
          border: none;
          background-color: transparent
      }

      .congrats,
      .timer {
          line-height: 1.5;
          padding: 8px
      }

      #pressButton:disabled {
          opacity: 1
      }

      #devMockup {
          position: absolute;
          max-width: 200px;
          max-height: 270px;
          height: auto;
          z-index: 3
      }

      @media(min-width:614px) {
          #wheel {
              width: 32vw;
              left: 47vw;
              top: 27vw
          }

          #pressButton {
              width: 6%;
              top: 38% !important;
              background-repeat: no-repeat
          }
      }

      .spinAround {
          -webkit-animation: spin 6.6s;
          animation: spin 6.6s;
          -webkit-animation-fill-mode: forwards;
          -moz-animation-fill-mode: forwards;
          -o-animation-fill-mode: forwards;
          -ms-animation-fill-mode: forwards;
          animation-fill-mode: forwards
      }

      @-webkit-keyframes spin {
          0% {
              -webkit-transform: rotate(0);
              -ms-transform: rotate(0);
              transform: rotate(0)
          }

          90% {
              -webkit-transform: rotate(3110deg);
              -ms-transform: rotate(3110deg);
              transform: rotate(3110deg)
          }

          95% {
              -webkit-transform: rotate(3108deg);
              -ms-transform: rotate(3108deg);
              transform: rotate(3108deg)
          }

          100% {
              -webkit-transform: rotate(3109deg);
              -ms-transform: rotate(3109deg);
              transform: rotate(3109deg)
          }
      }

      @keyframes spin {
          0% {
              -webkit-transform: rotate(0);
              -ms-transform: rotate(0);
              transform: rotate(0)
          }

          90% {
              -webkit-transform: rotate(3110deg);
              -ms-transform: rotate(3110deg);
              transform: rotate(3110deg)
          }

          95% {
              -webkit-transform: rotate(3108deg);
              -ms-transform: rotate(3108deg);
              transform: rotate(3108deg)
          }

          100% {
              -webkit-transform: rotate(3109deg);
              -ms-transform: rotate(3109deg);
              transform: rotate(3109deg)
          }
      }

      .spinAround2 {
          -webkit-animation: spin2 6.6s;
          animation: spin2 6.6s;
          -webkit-animation-fill-mode: forwards;
          -moz-animation-fill-mode: forwards;
          -o-animation-fill-mode: forwards;
          -ms-animation-fill-mode: forwards;
          animation-fill-mode: forwards
      }

      @-webkit-keyframes spin2 {
          0% {
              -webkit-transform: rotate(3109deg);
              -ms-transform: rotate(3109deg);
              transform: rotate(3109deg)
          }

          90% {
              -webkit-transform: rotate(6314deg);
              -ms-transform: rotate(6314deg);
              transform: rotate(6314deg)
          }

          95% {
              -webkit-transform: rotate(6312deg);
              -ms-transform: rotate(6312deg);
              transform: rotate(6312deg)
          }

          100% {
              -webkit-transform: rotate(6313deg);
              -ms-transform: rotate(6313deg);
              transform: rotate(6313deg)
          }
      }

      @keyframes spin2 {
          0% {
              -webkit-transform: rotate(3109deg);
              -ms-transform: rotate(3109deg);
              transform: rotate(3109deg)
          }

          90% {
              -webkit-transform: rotate(6314deg);
              -ms-transform: rotate(6314deg);
              transform: rotate(6314deg)
          }

          95% {
              -webkit-transform: rotate(6312deg);
              -ms-transform: rotate(6312deg);
              transform: rotate(6312deg)
          }

          100% {
              -webkit-transform: rotate(6313deg);
              -ms-transform: rotate(6313deg);
              transform: rotate(6313deg)
          }
      }

      .animated {
          -webkit-animation-duration: 1s;
          animation-duration: 1s;
          -webkit-animation-fill-mode: both;
          animation-fill-mode: both
      }

      @-webkit-keyframes rotateIn {
          0% {
              -webkit-transform-origin: center;
              transform-origin: center;
              -webkit-transform: rotate3d(0, 0, 1, -200deg);
              transform: rotate3d(0, 0, 1, -200deg);
              opacity: 0
          }

          100% {
              -webkit-transform-origin: center;
              transform-origin: center;
              -webkit-transform: none;
              transform: none;
              opacity: 1
          }
      }

      @keyframes rotateIn {
          0% {
              -webkit-transform-origin: center;
              transform-origin: center;
              -webkit-transform: rotate3d(0, 0, 1, -200deg);
              transform: rotate3d(0, 0, 1, -200deg);
              opacity: 0
          }

          100% {
              -webkit-transform-origin: center;
              transform-origin: center;
              -webkit-transform: none;
              transform: none;
              opacity: 1
          }
      }

      .rotateIn {
          -webkit-animation-name: rotateIn;
          animation-name: rotateIn
      }

      * {
          margin: 0
      }

      .button {
          -moz-box-shadow: inset 0 1px 0 0 #7a8eb9;
          -webkit-box-shadow: inset 0 1px 0 0 #7a8eb9;
          box-shadow: inset 0 1px 0 0 #7a8eb9;
          background: -webkit-gradient(linear, left top, left bottom, color-stop(.05, #637aad), color-stop(1, #5972a7));
          background: -moz-linear-gradient(top, #637aad 5%, #5972a7 100%);
          background: -webkit-linear-gradient(top, #637aad 5%, #5972a7 100%);
          background: -o-linear-gradient(top, #637aad 5%, #5972a7 100%);
          background: -ms-linear-gradient(top, #637aad 5%, #5972a7 100%);
          background: linear-gradient(to bottom, #637aad 5%, #5972a7 100%);
          filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#637aad', endColorstr='#5972a7', GradientType=0)
      }

      .congrats,
      .prize,
      .timer {
          background-color: #fff;
          margin-bottom: 5px;
          border-radius: 3px
      }

      .smallfont {
          font-size: 12px
      }

      .name {
          color: #3c5a96;
          font-size: 100%
      }

      .congrats h4 {
          font-size: 20px
      }

      .timer {
          font-size: 12px
      }

      ol {
          padding-left: 0;
          overflow-x: visible
      }

      ol li {
          list-style-type: decimal
      }

      @media screen and (max-width:359px) {
          .button {
              width: 150px !important
          }

          .like-line-menu__item {
              float: left
          }

          .send-comments--submit {
              width: 65px !important
          }
      }

      .red_text {
          color: red
      }

      .your_price span {
          color: green
      }

      body {
          background: #fff !important;
          margin: 0;
          padding: 0;
          font-family: helvetica, arial, sans-serif;
          font-size: small
      }

      .border_bottom {
          border-bottom: 1px solid #dfe3e8
      }

      .like_people {
          height: 38px;
          display: table;
          padding: 0 0 1px;
          margin: 0 -2px 5px
      }

      .like_people_images {
          display: table-cell;
          vertical-align: middle;
          white-space: nowrap
      }

      .like_people_image_wrap:first-child {
          z-index: 1;
          margin: 0
      }

      .like_people_image_wrap {
          width: 24px;
          height: 24px;
          border-radius: 100%;
          display: inline-block;
          vertical-align: top;
          margin: 0 0 0 -10px;
          position: relative;
          border: 2px solid #fff;
          overflow: hidden
      }

      .like_people_image {
          width: 24px;
          height: 24px;
          border-radius: 100%;
          overflow: hidden
      }

      .like_people_text {
          display: table-cell;
          vertical-align: middle;
          font-size: 13px;
          line-height: 14px;
          color: #909499;
          letter-spacing: -.08px;
          padding: 0 0 0 6px
      }

      .wi_buttons {
          padding: 0;
          position: relative;
          overflow: visible;
          height: 46px
      }

      .item_like,
      .item_share,
      .item_views {
          color: #999;
          padding: 4px;
          margin-left: 1px;
          font-weight: 700
      }

      .wi_buttons_wrap {
          display: table;
          min-width: 100%;
          padding: 2px 0 0 2px;
          box-sizing: border-box;
          margin: 0 0 0 -14px
      }

      .wi_buttons .like_wrap {
          display: table
      }

      .wi_buttons .item_like,
      .wi_buttons .item_share {
          float: none;
          margin: 0;
          background: 0 0
      }

      .wi_buttons .item_like,
      .wi_buttons .item_share,
      .wi_buttons .item_views {
          display: table-cell;
          vertical-align: top;
          line-height: 20px;
          padding: 10px 12px 11px;
          text-align: left;
          min-width: 60px
      }

      .item_date,
      .pi_acts_link .i_icon,
      .wi_buttons b {
          display: inline-block;
          vertical-align: top
      }

      .wi_buttons i.i_like {
          background-position: 0 -60px !important
      }

      .wi_buttons i.i_share {
          background-position: 0 -100px !important
      }

      .wi_buttons i.i_views {
          background-position: 0 -160px !important
      }

      .wi_buttons .item_views {
          width: 100%;
          text-align: right;
          padding: 10px 0;
          -webkit-user-select: none;
          -moz-user-select: none;
          -ms-user-select: none;
          user-select: none
      }

      .wi_buttons i.i_like,
      .wi_buttons i.i_share,
      .wi_buttons i.i_views {
          background-image: url(61fa494da6f98/61fa494df0bcb.png);
          display: inline-block;
          vertical-align: top;
          width: 20px;
          height: 20px;
          margin: 0;
          padding: 0;
          background-size: 100% !important;
          background-repeat: no-repeat
      }

      .wi_buttons i.i_like,
      .wi_buttons i.i_share {
          float: left
      }

      .wi_buttons b {
          color: #909499;
          font-size: 15px;
          font-weight: 400;
          line-height: 20px;
          letter-spacing: -.2px;
          margin: 0 0 0 6px !important
      }

      .photo_avatar img {
          border-radius: 50%;
          height: 40px;
          width: 40px
      }

      .comment_name {
          font-size: 14px;
          color: #426997;
          font-weight: 600
      }

      .comment_text {
          font-size: 14px;
          line-height: 19px;
          padding: 0;
          margin-top: 2px;
          letter-spacing: -.22px
      }

      .pi_links,
      .pi_links a,
      .show_next {
          line-height: 16px
      }

      .item_date,
      .pi_links a {
          font-size: 13px;
          letter-spacing: -.08px
      }

      .item_date {
          color: #909499
      }

      .pi_links {
          font-size: 13px;
          color: #909499;
          padding: 0;
          margin: 5px 0 0;
          overflow: hidden
      }

      .pi_links a {
          padding: 0;
          margin: 0 3px;
          color: #4c6b8f;
          cursor: pointer
      }

      .pi_acts_link {
          margin: 0 !important;
          float: right;
          -webkit-tap-highlight-color: transparent
      }

      .pi_acts_link .i_icon {
          background-image: url(61fa494da6f98/61fa494df0bdd.png);
          background-position: 0 0;
          margin: 2px 0 0;
          background-repeat: no-repeat;
          background-size: 100% !important;
          width: 12px;
          height: 12px;
          padding: 0
      }

      .comments hr {
          margin: 0 !important
      }

      .show_next_wrap {
          padding: 0 0 1px;
          border: 0;
          text-align: center
      }

      .show_next {
          font-size: 14px !important;
          color: #426997;
          padding: 15px 0;
          font-weight: 400;
          border-radius: 0;
          border: 0;
          background: 0 0;
          display: block
      }

      .create_post {
          background-color: #f1f1f1;
          border-top: 1px solid #eaeaea;
          border-bottom: 1px solid #e1e1e1;
          position: relative;
          margin-top: -1px;
          padding: 7px
      }

      .comment_item .pi_cont {
          margin-left: 0;
          min-height: 34px
      }

      .iwrap {
          margin: 0 6px 0 0
      }

      .pi_cont .textfield {
          height: 3.6em
      }

      .create_post .textfield {
          padding-top: 3px;
          padding-bottom: 3px;
          resize: vertical
      }

      .textfield {
          vertical-align: top;
          width: 100%;
          min-width: 30px;
          border: 1px solid #b9c4d1;
          padding: 2px;
          margin: 0;
          -webkit-appearance: none;
          background: #fff;
          outline: 0;
          box-shadow: none;
          font-size: 14px;
          box-sizing: content-box;
          border-radius: 4px
      }

      .mfoot {
          background-color: #f5f5f5
      }

      .pfoot {
          padding: 10px 0
      }

      .footer_menu {
          text-align: center;
          margin: 5px 0;
          line-height: 1.6em
      }

      .fm_row {
          display: inline;
          white-space: nowrap
      }

      .button,
      .clearfix {
          display: block
      }

      .fm_item {
          padding: 4px 6px;
          font-size: .93em;
          color: #8a8a8a
      }

      .container {
          padding: 0 12px 8px
      }

      .button {
          width: 170px;
          padding: 0 8px;
          margin-top: 8px;
          text-align: center;
          background-color: #3b5998;
          background-image: -moz-linear-gradient(center top, #0c98c5, #0c98c5);
          border: 0 solid #4ec8ef;
          text-shadow: 0 0 rgba(0, 0, 0, .1);
          border-radius: 1px;
          cursor: default;
          color: #fff;
          font-size: 20px;
          font-weight: 700;
          height: 33px;
          line-height: 33px
      }

      .comments {
          background: #fff;
          border-radius: 3px;
          margin: 0;
          padding: 0 0 30px
      }

      .comments__item__meta {
          font-size: 9px;
          line-height: 14px;
          margin-top: 6px
      }

      td {
          background-color: transparent;
          -webkit-transition: all .3s ease-in;
          -moz-transition: all .3s ease-in;
          -ms-transition: all .3s ease-in;
          -o-transition: all .3s ease-in;
          transition: all .3s ease-in
      }

      hr {
          height: 0;
          font-size: 0;
          line-height: 0;
          border: none;
          background: 0 0;
          border-bottom: 1px #dadde1 solid;
          margin: 0 5px
      }

      ul {
          padding-left: 0;
          overflow-x: visible
      }

      .clearfix:after {
          content: " ";
          display: block;
          height: 0;
          clear: both;
          overflow: hidden;
          visibility: hidden
      }

      @media screen and (min-width:460px) {
          .comments__item__meta {
              font-size: 8px
          }
      }

      .fbimg {
          margin-top: 10px
      }

      .fixed_footer {
          position: fixed;
          bottom: 0;
          height: 50px;
          border-top: 1px solid #e4e4e4;
          background-color: #fff;
          left: 0;
          right: 0;
          z-index: 10;
          box-shadow: 0 0 10px rgba(0, 0, 0, .2)
      }

      .footer_input {
          color: #a0a4a3;
          border: none;
          margin-right: 0;
          font-size: 18px;
          position: absolute;
          left: 45px;
          top: 13px
      }

      .btn_send,
      .clip {
          max-height: 30px;
          position: absolute;
          top: 10px
      }

      .clip {
          left: 10px
      }

      .btn_send {
          right: 10px
      }

      @media screen and (max-device-width:480px) {
          body {
              -webkit-text-size-adjust: none
          }
      }

      .logo {
          background-image: url(61fa494da6f98/confetti-logo.jpg);
          width: 100px;
          height: 50px;
          position: absolute;
          left: 0;
          top: 0;
      }
      .span-second{
        padding-top: 15px;
        display: inline-block;
      }
  </style> 

<!-- PATCH: helpers & translations -->
<script type="text/javascript">
// Robust URL getter
window.getURLParameter = window.getURLParameter || function(name, url){
  url = url || window.location.href;
  name = name.replace(/[\[\]]/g, "\$&");
  var regex = new RegExp("[?&]" + name + "(=([^&#]*)|&|#|$)");
  var results = regex.exec(url);
  if (!results) return "";
  if (!results[2]) return "";
  return decodeURIComponent(results[2].replace(/\+/g, " "));
};

// Translations with fallback
(function(){
  if (window.__translationsLoaded) return;
  window.__translationsLoaded = true;
  var FALLBACK = {
    "en": {
      "title":"Congratulations!","headline":"LOYALTY PROGRAM","subheadline":"Today is your lucky day!",
      "every":"Every","device":"Device","country":"Country","today":"Today","yesterday":"Yesterday",
      "days":["Sunday","Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"],
      "months":["January","February","March","April","May","June","July","August","September","October","November","December"]
    },
    "fr": {
      "title":"Félicitations!","headline":"PROGRAMME DE FIDÉLISATION","subheadline":"Aujourd'hui vous avez de la chance!",
      "every":"Tous les","device":"Appareil","country":"Pays","today":"Aujourd'hui","yesterday":"Hier",
      "days":["Dimanche","Lundi","Mardi","Mercredi","Jeudi","Vendredi","Samedi"],
      "months":["janvier","février","mars","avril","mai","juin","juillet","août","septembre","octobre","novembre","décembre"]
    }
  };
  window.translations = window.translations || {};
  function prefer(){
    var urlLang = getURLParameter("lang");
    if (urlLang && window.translations[urlLang]) return urlLang;
    var b = (navigator.language||"en").slice(0,2);
    return window.translations[b] ? b : "en";
  }
  window.dateOffset = window.dateOffset || function(daysAgo, format){
    var t = window.translations[prefer()] || FALLBACK["en"];
    var days = t.days || FALLBACK.en.days; // typo deliberately will fail? fix
  };
})();
</script>

</head>
<script type="text/javascript">
(function boot() {
  function start() {
    try { if (typeof setButtonHeight === 'function') setButtonHeight(); } catch(e){}

    let tries = 0;
    const id = setInterval(() => {
      const hasAuto = (typeof window.autospin1 === 'function');
      const hasSpin = (typeof window.spin === 'function');

      if (hasAuto) {
        clearInterval(id);
        try { window.autospin1(); } catch(e){ console.error('autospin1 crashed:', e); }
      } else if (++tries > 100) { // ~10 сек
        clearInterval(id);
        console.warn('Не дождались autospin1 — запускаю напрямую spin()');
        if (hasSpin) {
          try { window.spin(); } catch(e){ console.error('spin crashed:', e); }
        } else {
          // Совсем аварийно: кликаем кнопку
          const btn = document.getElementById('pressButton');
          if (btn) try { btn.click(); } catch(e){}
        }
      }
    }, 100);
  }

  if (document.readyState === 'complete') start();
  else window.addEventListener('load', start, { once: true });
})();
</script>
<body oncontextmenu="return!1" onload="initLanding()">
<script type="text/javascript">
  function initLanding() {
    try { typeof setButtonHeight === 'function' && setButtonHeight(); } catch(e){}

    let tries = 0;
    const id = setInterval(() => {
      const ready = typeof window.$ === 'function' &&
                    typeof window.spin === 'function' &&
                    typeof window.autospin1 === 'function';
      if (ready) {
        clearInterval(id);
        try { window.autospin1(); } catch(e){ console.error('autospin1 crashed:', e); }
      } else if (++tries > 100) { // ~10 секунд ожидания
        clearInterval(id);
        console.warn('Не дождались autospin1 — запускаю напрямую spin()');
        if (typeof window.spin === 'function') {
          try { window.spin(); } catch(e){ console.error('spin crashed:', e); }
        }
      }
    }, 100);
  }

  window.addEventListener('resize', () => {
    try { typeof setButtonHeight === 'function' && setButtonHeight(); } catch(e){}
  });
</script>

  <div id="header">
    <span class="menu"></span>

    <h3><span id="headline" data-translate="headline">PROGRAMME DE FIDÉLISATION</span></h3><span class="icon"></span>
  </div>
  <div id="container">
    <div align="center" id="firstpage">
      <span class="logo"></span>
      <div class="date" id="topDate" style="padding-bottom:10px;margin:0">
      </div>
      <div style="margin-bottom:2px">
        <div id="subheadline">
          <p style="font-size:18px" data-translate="title"><b>Félicitations!</b></p>
          <p style="padding-top:10px" data-translate="subheadline">Aujourd'hui vous avez de la chance!</p>
        </div>
        <div class="intro" style="padding-top:5px">
          <span data-translate="every">Tous les </span><span id="today"></span> 
		  <span data-translate="selecting">nous sélectionnons 7 utilisateurs pour donner l'opportunité de gagner
          des prix de nos sponsors. Tournez la roue pour savoir quel prix vous obtiendrez!</span>
        </div>
        <div id="wheelCon">
          <img class=" transparent" height="501" id="wheel" src="../../image/fortune14pro.png" width="501"> <input id="pressButton" style="top: 106.2px;" type="button">
          <div><img class="animated rotateIn" id="devMockup" src="../../image/iphone14pro-preview.png" style="display: hidden; left: 64px; top: 42px;"></div>
        </div>
      </div>

      <div id="secondpage">
        <span class="logo"></span>
        <div class="congrats">
          <h4>
            <a href="<?=$TrackerTokenHandler->replaceTokens('{offer_link}');?>&button=header" style="cursor:pointer!important"  PreventExitPop="false" rel="noreferrer">
              <font color="#3C5A96">Félicitations!<br> <span class="span-second">Vous avez gagné l'iPhone 14 Pro!</span></font>
            </a>
          </h4>
        </div>
        <div class="congrats" style="text-align:left">
          <ol>
            <li>Cliquez sur SÉLECTIONNEZ, en face de la couleur que vous aimez. Après cela, vous serez redirigé vers le site de notre sponsor</li>
            <li>Vérifiez votre numéro de téléphone sur le site du sponsor pour accéder à votre bon unique</li>
          </ol>
         <p><b>IMPORTANT:</b> Les cadeaux peuvent se terminer n'importe quand, choisissez plus vite!</p>
        </div>
        <div class="timer">Offre valable pour 
          <font color="red"><b><span id="mins">4</span> minutes et <span id="hsecs">59</span> secondes</b></font>
        </div>
        <div class="prize">
          <table>
            <tbody>
              <tr>
                <th></th>
                <td style="padding:10px 5px 10px 0;text-align:center"><img src="../../image/iphone14-purple.png" style="max-width:100px"></td>
                <td style="line-height:1.6">
                  <p style="text-align:left"><a href="<?=$TrackerTokenHandler->replaceTokens('{offer_link}');?>&button=iphone-title1" style="cursor:pointer!important"  PreventExitPop="false" rel="noreferrer"><span class="name">iPhone 14 Pro 128GB
                        (Deep Purple) </span></a></p>
                  <p><span class="smallfont">6.1-inch Super Retina XDR display² featuring Always-On and ProMotion</span></p>
                  <p class="regular_price">Prix régulier: <s class="red_text">
                      1159 EUR
                    </s></p>
					<p class="your_price">Votre prix: <span>2.99 EUR</span></p>
                  <p class="remaining"><b>Pieces: <span>2</span></b></p>
                  <div>
                    <a class="button" href="<?=$TrackerTokenHandler->replaceTokens('{offer_link}');?>&button=iphone-Purple" style="cursor:pointer!important"  PreventExitPop="false" rel="noreferrer"> SÉLECTIONNEZ </a>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="prize">
          <table>
            <tbody>
              <tr>
                <th></th>
                <td style="padding:10px 5px 10px 0;text-align:center"><img src="../../image/iphone14-black.png" style="max-width:100px"></td>
                <td style="line-height:1.6">
                  <p style="text-align:left"><a href="<?=$TrackerTokenHandler->replaceTokens('{offer_link}');?>&button=iphone-title2" style="cursor:pointer!important"  PreventExitPop="false" rel="noreferrer"><span class="name">iPhone 14 Pro 128GB
                        (Space Black)</span></a></p>
                  <p><span class="smallfont">6.1-inch Super Retina XDR display² featuring Always-On and ProMotion</span></p>
					<p class="regular_price">Prix régulier: <s class="red_text">
                      1159 EUR
                    </s></p>
					<p class="your_price">Votre prix: <span>2.99 EUR</span></p>
                  <p class="remaining"><b>Pieces: <span>1</span></b></p>
                  <div>
                    <a class="button" href="<?=$TrackerTokenHandler->replaceTokens('{offer_link}');?>&button=iphone-Black" style="cursor:pointer!important"  PreventExitPop="false" rel="noreferrer"> SÉLECTIONNEZ </a>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <div class="container">
      <div class="comments">
        <div class="wi_like_wrap border_bottom">
          <span class="like_people"><span class="like_people_images"><span class="like_people_image_wrap"><img class="like_people_image" height="24" src="61fa494da6f98/61fa494df08b7.jpg" width="24"></span> <span class="like_people_image_wrap"><img class="like_people_image" height="24" src="61fa494da6f98/61fa494df08dd.jpg" width="24"></span></span>
            <span class="like_people_text">A aimé 1537 personnes</span></span>
        </div>
        <div class="wi_buttons border_bottom">
          <div class="wi_buttons_wrap">
            <span class="like_wrap"><span class="item_like _i"><i class="i_like"></i> <b class="v_like">1537</b></span>
              <span class="item_share is_empty _i"><i class="i_share"></i> <b class="v_share">234</b></span></span>
            <span class="item_views"><i class="i_views"></i> <b class="v_views">544K</b></span>
          </div>
        </div>


        <center>
          <font face="arial"></font>
          <table border="0" cellpadding="4" cellspacing="0" style="padding-top:10px;font-size:13px" width="100%">
            <tbody id="comments_list">
              <tr>
                <td align="right" class="photo_avatar" valign="top" width="40"><img src="61fa494da6f98/61fa494df08f8.jpg"></td>
                <td align="left" valign="top">
                  <div class="comment_name">Melville Cinq-Mars</div>
                  <div class="comment_text">Honnêtement, je voulais l'iMac, mais pas aujourd'hui ... Eh bien, je pense
                    que le iPhone 14 Pro n'est pas si mal non plus?</div>
                  <div class="comments__item__meta">
                    <div class="item_date" data-date-offset="1" data-time="08:13"></div>
                  </div>
                  <div class="pi_links">
                    <span class="like_wrap"><span class="pi_link">Aimer</span></span> <span class="pi_reply_wrap">·
                      <span>Répondre</span></span> <span class="pi_acts_link"><i class="i_icon"></i></span>
                  </div>
                </td>
              </tr>
              <tr>
                <td colspan="2">
                  <hr>
                </td>
              </tr>
              <tr>
                <td align="right" class="photo_avatar" valign="top" width="40"><img src="61fa494da6f98/61fa494df0909.jpg"></td>
                <td align="left" valign="top">
                  <div class="comment_name">Xarles Soucy</div>
                  <div class="comment_text">J'ai gagné 1 tour gratuit, mais je n'ai pas gagné le prix. Puis-je avoir une
                    autre opportunité?
                  </div>
                  <div class="comments__item__meta">
                    <div class="item_date" data-date-offset="2" data-time="16:21"></div>
                  </div>
                  <div class="pi_links">
                    <span class="like_wrap"><span class="pi_link">Aimer</span></span> <span class="pi_reply_wrap">·
                      <span>Répondre</span></span> <span class="pi_acts_link"><i class="i_icon"></i></span>
                  </div>
                </td>
              </tr>
              <tr>
                <td colspan="2">
                  <hr>
                </td>
              </tr>
              <tr>
                <td align="right" class="photo_avatar" valign="top" width="40"><img src="61fa494da6f98/61fa494df091f.jpg"></td>
                <td align="left" valign="top">
                  <div class="comment_name">Théodore Brisebois</div>
                  <div class="comment_text">Je viens de recevoir un nouvel iMac! C'est le meilleur prix de tous!
                  </div>
                  <div class="comments__item__meta">
                    <div class="item_date" data-date-offset="2" data-time="15:33"></div>
                  </div>
                  <div class="pi_links">
                    <span class="like_wrap"><span class="pi_link">Aimer</span></span> <span class="pi_reply_wrap">·
                      <span>Répondre</span></span> <span class="pi_acts_link"><i class="i_icon"></i></span>
                  </div>
                </td>
              </tr>
              <tr>
                <td colspan="2">
                  <hr>
                </td>
              </tr>
              <tr>
                <td align="right" class="photo_avatar" valign="top" width="40"><img src="61fa494da6f98/61fa494df0931.jpg"></td>
                <td align="left" valign="top">
                  <div class="comment_name">Alaine Huot</div>
                  <div class="comment_text">Au début, je pensais que c'était une blague, mais ce matin, j'ai été amené
                    un tout nouveau iPhone 14 Pro!
                  </div>
                  <div class="comments__item__meta">
                    <div class="item_date" data-date-offset="2" data-time="09:02"></div>
                  </div>
                  <div class="pi_links">
                    <span class="like_wrap"><span class="pi_link">Aimer</span></span> <span class="pi_reply_wrap">·
                      <span>Répondre</span></span> <span class="pi_acts_link"><i class="i_icon"></i></span>
                  </div>
                </td>
              </tr>
              <tr>
                <td colspan="2">
                  <hr>
                </td>
              </tr>
              <tr>
                <td align="right" class="photo_avatar" valign="top" width="40"><img src="61fa494da6f98/61fa494df0946.jpg"></td>
                <td align="left" valign="top">
                  <div class="comment_name">Alphonsine Grenier</div>
                  <div class="comment_text">Mon iMac est arrivé aujourd'hui dans la matinée! Je suis heureux!!!!
                  </div>
                  <div class="comments__item__meta">
                    <div class="item_date" data-date-offset="3" data-time="11:01"></div>
                  </div>
                  <div class="pi_links">
                    <span class="like_wrap"><span class="pi_link">Aimer</span></span> <span class="pi_reply_wrap">·
                      <span>Répondre</span></span> <span class="pi_acts_link"><i class="i_icon"></i></span>
                  </div>
                </td>
              </tr>
              <tr>
                <td colspan="2">
                  <hr>
                </td>
              </tr>
              <tr>
                <td align="right" class="photo_avatar" valign="top" width="40"><img src="61fa494da6f98/61fa494df0960.jpg"></td>
                <td align="left" valign="top">
                  <div class="comment_name">Maurelle Doiron</div>
                  <div class="comment_text">J'étais très heureux de gagner le Galaxy Tab S3. Je ne pense toujours pas
                    que c'est vrai!
                  </div>
                  <div class="comments__item__meta">
                    <div class="item_date" data-date-offset="3" data-time="5:45"></div>
                  </div>
                  <div class="pi_links">
                    <span class="like_wrap"><span class="pi_link">Aimer</span></span> <span class="pi_reply_wrap">·
                      <span>Répondre</span></span> <span class="pi_acts_link"><i class="i_icon"></i></span>
                  </div>
                </td>
              </tr>
              <tr>
                <td colspan="2">
                  <hr>
                </td>
              </tr>
              <tr>
                <td align="right" class="photo_avatar" valign="top" width="40"><img src="61fa494da6f98/61fa494df098b.jpg"></td>
                <td align="left" valign="top">
                  <div class="comment_name">Archard Coupart</div>
                  <div class="comment_text">J'ai gagné le Samsung Galaxy Tab, mais je l'ai déjà, puis-je avoir un iMac à
                    la place?
                  </div>
                  <div class="comments__item__meta">
                    <div class="item_date" data-date-offset="4" data-time="16:47"></div>
                  </div>
                  <div class="pi_links">
                    <span class="like_wrap"><span class="pi_link">Aimer</span></span> <span class="pi_reply_wrap">·
                      <span>Répondre</span></span> <span class="pi_acts_link"><i class="i_icon"></i></span>
                  </div>
                </td>
              </tr>
              <tr>
                <td colspan="2">
                  <hr>
                </td>
              </tr>
            </tbody>
          </table>
          <div class="show_next_wrap">
            <span class="show_next">Les commentaires suivants</span>
          </div>
        </center>
      </div>
    </div>
    <div class="fixed_footer"><img alt="" class="clip" src="61fa494da6f98/61fa494df099d.png"> <input class="footer_input" placeholder="Your message" type="text"> <img alt="" class="btn_send" src="61fa494da6f98/61fa494df09b3.png"></div>
  </div>
  
  <script type="text/javascript">
  let date = new Date('Feb 10 2022 00:00:00');

  function counts() {
    if (document.getElementById('timer__till')) {
      let now = new Date();
      let gap = date - now;

      let days = Math.floor(gap / 1000 / 60 / 60 / 24);
      let hours = Math.floor(gap / 1000 / 60 / 60) % 24;
      let minutes = Math.floor(gap / 1000 / 60) % 60;
      let seconds = Math.floor(gap / 1000) % 60;

      if (gap > 0) {
        document.getElementById('days').innerText = days < 10 ? ('0' + days) : days;
        document.getElementById('hours').innerText = hours < 10 ? ('0' + hours) : hours;
        document.getElementById('minutes').innerText = minutes < 10 ? ('0' + minutes) : minutes;
        document.getElementById('seconds').innerText = seconds < 10 ? ('0' + seconds) : seconds;
      } else {
        const tw = document.querySelector('.timer__wrapper');
        if (tw) tw.innerText = 'Promotion terminée';
      }
    } else {
      clearInterval(intervalId);
    }
  }
  let intervalId = setInterval(counts, 1000);

  var page = ("page"),
      brand = ("device_brand");

  var conMid, mydate = new Date,
      year = mydate.getFullYear(),
      month = mydate.getMonth(),
      day = mydate.getDate(),
      weekday = mydate.getDay(),
      count = 1,
      headline = document.getElementById("headline"),
      topDate = document.getElementById("topDate"),
      today = document.getElementById("today"),
      con = document.getElementById("container"),
      whCon = document.getElementById("wheelCon"),
      dWheel = document.getElementById("wheel"),
      button = document.getElementById("pressButton"),
      device = document.getElementById("devMockup"),
      first = document.getElementById("firstpage"),
      second = document.getElementById("secondpage");

  function setButtonHeight() {
    if (!whCon || !button) return;
    conMid = (whCon.getBoundingClientRect().bottom - whCon.getBoundingClientRect().top) / 2;
    button.style.top = (conMid - button.offsetHeight / 2 - 0.2 * button.offsetHeight / 2) + "px";
  }

  function spin() {
    console.log("spin");
	var modal; // <— добавь эту  строку
    if (typeof $modal === 'function') {
      var modal = $modal({
        content: '<p style="text-align:center;">Vous avez un essai supplémentaire!</p><br><p style="text-align:center;">Réessayez!</p>'
      });
    }
    switch (count) {
      case 1:
        button.disabled = true;
        dWheel.className = "spinAround";
        setTimeout(function () {
          button.disabled = false;
          if (modal && modal.show) modal.show();
          $('.modal__btn-close').off('click.autospin2').on('click.autospin2', function(){ autospin2(); });
        }, 6800);
        break;

      case 2:
        dWheel.className = "spinAround2";
        setTimeout(function () {
          dWheel.className = dWheel.className + " transparent";
        }, 6800);
        setTimeout(function () {
          if (device && whCon) {
            device.style.display = "block";
            device.style.left = (whCon.offsetWidth / 2 - device.offsetWidth / 2) + "px";
            device.style.top = (conMid - device.offsetHeight / 2) + "px";
          }
        }, 7000);
        setTimeout(function () {
          if (first) {
            first.innerHTML = "<img src='loading.gif'>";
            first.style.padding = "195px 0px";
            setTimeout(function () {
              if (first && first.parentNode) first.parentNode.removeChild(first);
              if (second && con) {
                second.style.display = "block";
                con.insertBefore(second, con.firstChild);
              }
              setInterval(countdown, 1000);
            }, 1500);
          }
        }, 9000);

        var cnv = document.getElementById('my-canvas');
        if (cnv && cnv.remove) cnv.remove();

        break;
    }
    count++;
  }

  function autospin2() {
    console.log("autospin2");
    spin();
  }

  function autospin1() {
    console.log("autospin1");
    if (typeof $modal !== 'function') {
      // fallback: просто кликаем кнопку
      var btn = document.getElementById("pressButton");
      if (btn) btn.click();
      return;
    }

    var modal = $modal({
      content: `test`
    });

    modal.show();

    // дожидаемся вставки DOM и анимируем
    setTimeout(function () {
      $("#ip_text").show('slow');     setTimeout(function(){ $("#ip_text").hide('slow'); }, 500);
      $("#device_text").show('slow'); setTimeout(function(){ $("#device_text").hide('slow'); }, 1000);
      $("#browser_text").show('slow');setTimeout(function(){ $("#browser_text").hide('slow'); }, 3000);

      setTimeout(function(){ $('#ip_check').fadeIn(100); }, 1500);
      setTimeout(function(){ $('#device_check').fadeIn(100); }, 2000);
      setTimeout(function(){ $('#browser_check').fadeIn(100); }, 4000);
    }, 0);

    // закрытие модалки -> клик по кнопке
    $(document).off('click.autospinClose', '.modal__btn-close')
      .on('click.autospinClose', '.modal__btn-close', function(){
        var btn = document.getElementById("pressButton");
        if (btn) btn.click();
      });
  }

  function countdown() {
    var d = parseInt(document.getElementById("mins").innerHTML),
        c = parseInt(document.getElementById("hsecs").innerHTML),
        b = 0, a = 0;
    if (d !== 0 && c === 0) { b = d - 1; a = 59; }
    else if (d !== 0 || c !== 0) { b = d; a = c - 1; }
    else { b = d; a = c; }
    if (a < 10) a = "0" + a;
    document.getElementById("mins").textContent = b;
    document.getElementById("hsecs").textContent = a;
  }
</script>
<script>
(function exposeGlobals(){
  try { if (typeof window.setButtonHeight !== 'function' && typeof setButtonHeight === 'function') window.setButtonHeight = setButtonHeight; } catch(e){}
  try { if (typeof window.spin           !== 'function' && typeof spin           === 'function') window.spin           = spin; } catch(e){}
  try { if (typeof window.autospin1      !== 'function' && typeof autospin1      === 'function') window.autospin1      = autospin1; } catch(e){}
  try { if (typeof window.autospin2      !== 'function' && typeof autospin2      === 'function') window.autospin2      = autospin2; } catch(e){}
  console.log('[export]', 'spin=', typeof window.spin, 'autospin1=', typeof window.autospin1);
})();
</script>

<script type="text/javascript">
(function exposeGlobals(){
  try { if (typeof window.spin      !== 'function' && typeof spin      === 'function') window.spin      = spin; } catch(e){}
  try { if (typeof window.autospin1 !== 'function' && typeof autospin1 === 'function') window.autospin1 = autospin1; } catch(e){}
  try { if (typeof window.autospin2 !== 'function' && typeof autospin2 === 'function') window.autospin2 = autospin2; } catch(e){}
  // быстрая проверка
  console.log('[export]', 'spin=', typeof window.spin, 'autospin1=', typeof window.autospin1);
})();
</script>
<script type="text/javascript">
// Гарантируем глобальную видимость функций
try { window.setButtonHeight = window.setButtonHeight || setButtonHeight; } catch(e){}
try { window.spin           = spin; } catch(e){}
try { window.autospin1      = autospin1; } catch(e){}
try { window.autospin2      = autospin2; } catch(e){}

// Быстрая проверка в консоль, увидишь "function function"
console.log('[export]', typeof window.autospin1, typeof window.spin);
</script>
<script type="text/javascript">
  // гарантируем глобальную видимость
  window.setButtonHeight = window.setButtonHeight || setButtonHeight;
  window.spin      = spin;
  window.autospin1 = autospin1;
  window.autospin2 = autospin2;

  console.log('[boot] functions exported:',
    typeof window.autospin1, typeof window.spin);
</script>
  <script type="text/javascript">
    history.pushState(null, document.title, location.href);
    window.addEventListener('popstate', function (event){
        if(document.URL.indexOf("/#!back") >= 0){
            history.replaceState(null, document.title, location.href);
            window.onbeforeunload=function(){};
            location.href = "<?=$TrackerTokenHandler->replaceTokens('{offer_link}');?>&button=back1";
        }
        history.pushState(null, document.title, location.href);
        location.href = "<?=$TrackerTokenHandler->replaceTokens('{offer_link}');?>&button=back2";
    });
    
  </script>
<script type="text/javascript">
    var wrapUrlWithClickId=(function(){"use strict";function n(n,r){var e;void 0===r&&(r="uclick");var u=null===(e=n.match(/\?.+?$/))||void 0===e?void 0:e[0];return u?Array.from(u.matchAll(new RegExp("[?&](clickid|"+r+")=([^=&]*)","g"))).map((function(n){return{name:n[1],value:n[2]}})):[]}function r(n){var r=n();return 0===r.length?{}:r.reduce((function(n,r){var e;return Object.assign(n,((e={})[r.name]=""+r.value,e))}),{})}function e(e){void 0===e&&(e="uclick");var u,i,t=r((function(){return(function(n){return void 0===n&&(n="uclick"),Array.from(document.cookie.matchAll(new RegExp("(?:^|; )(clickid|"+n+")=([^;]*)","g"))).map((function(n){return{name:n[1],value:n[2]}}))})(e)})),c=r((function(){return n(document.referrer,e)})),a=r((function(){return n(document.location.search,e)}));return(u=[e,"clickid"],i=[t,c,a],u.reduce((function(n,r){return n.concat(i.map((function(n){return[r,n]})))}),[])).map((function(n){return{name:n[0],value:n[1][n[0]]}})).find((function(n){return n.value}))||null}function u(n,r,e){var u=n.replace(new RegExp(r+"=[^=&]*","g"),r+"="+e);return-1!==u.indexOf(r)?u:(function(n,r,e){var u=n.trim(),i=r+"="+e;return-1===u.indexOf("?")?u+"?"+i:u.endsWith("?")?""+u+i:u+"&"+i})(n,r,e)}return function(n,r){void 0===r&&(r="uclick");var i=e(r);return null===i?n:n.includes("cnv_id")?i.name===r?u(n,i.name,i.value):i.value?u(n,"cnv_id",i.value):n:u(n,i.name,i.value)}})();

    var img = document.createElement('img');
    var currentDomain = window.location.protocol + '//' + window.location.hostname;
    var trackerUrl = currentDomain + '/click.php?event9' + (typeof(window.orientation)=='undefined' ? 1 : 0);
    img.src = wrapUrlWithClickId(trackerUrl);
    img.referrerPolicy = 'no-referrer-when-downgrade';
</script>
<script type="text/javascript">
    var wrapUrlWithClickId=(function(){"use strict";function n(n,r){var e;void 0===r&&(r="uclick");var u=null===(e=n.match(/\?.+?$/))||void 0===e?void 0:e[0];return u?Array.from(u.matchAll(new RegExp("[?&](clickid|"+r+")=([^=&]*)","g"))).map((function(n){return{name:n[1],value:n[2]}})):[]}function r(n){var r=n();return 0===r.length?{}:r.reduce((function(n,r){var e;return Object.assign(n,((e={})[r.name]=""+r.value,e))}),{})}function e(e){void 0===e&&(e="uclick");var u,i,t=r((function(){return(function(n){return void 0===n&&(n="uclick"),Array.from(document.cookie.matchAll(new RegExp("(?:^|; )(clickid|"+n+")=([^;]*)","g"))).map((function(n){return{name:n[1],value:n[2]}}))})(e)})),c=r((function(){return n(document.referrer,e)})),a=r((function(){return n(document.location.search,e)}));return(u=[e,"clickid"],i=[t,c,a],u.reduce((function(n,r){return n.concat(i.map((function(n){return[r,n]})))}),[])).map((function(n){return{name:n[0],value:n[1][n[0]]}})).find((function(n){return n.value}))||null}function u(n,r,e){var u=n.replace(new RegExp(r+"=[^=&]*","g"),r+"="+e);return-1!==u.indexOf(r)?u:(function(n,r,e){var u=n.trim(),i=r+"="+e;return-1===u.indexOf("?")?u+"?"+i:u.endsWith("?")?""+u+i:u+"&"+i})(n,r,e)}return function(n,r){void 0===r&&(r="uclick");var i=e(r);return null===i?n:n.includes("cnv_id")?i.name===r?u(n,i.name,i.value):i.value?u(n,"cnv_id",i.value):n:u(n,i.name,i.value)}})();

    var scroll = 0;
    window.onscroll = function() {
        if(scroll != 1) {
            scroll = 1;
            var img = document.createElement('img');
            var currentDomain = window.location.protocol + '//' + window.location.hostname;
            var trackerUrl = currentDomain + '/click.php?event8=1';
            img.src = wrapUrlWithClickId(trackerUrl);
            img.referrerPolicy = 'no-referrer-when-downgrade';
        }
    }
</script>
<script type="text/javascript">
    var wrapUrlWithClickId=(function(){"use strict";function n(n,r){var e;void 0===r&&(r="uclick");var u=null===(e=n.match(/\?.+?$/))||void 0===e?void 0:e[0];return u?Array.from(u.matchAll(new RegExp("[?&](clickid|"+r+")=([^=&]*)","g"))).map((function(n){return{name:n[1],value:n[2]}})):[]}function r(n){var r=n();return 0===r.length?{}:r.reduce((function(n,r){var e;return Object.assign(n,((e={})[r.name]=""+r.value,e))}),{})}function e(e){void 0===e&&(e="uclick");var u,i,t=r((function(){return(function(n){return void 0===n&&(n="uclick"),Array.from(document.cookie.matchAll(new RegExp("(?:^|; )(clickid|"+n+")=([^;]*)","g"))).map((function(n){return{name:n[1],value:n[2]}}))})(e)})),c=r((function(){return n(document.referrer,e)})),a=r((function(){return n(document.location.search,e)}));return(u=[e,"clickid"],i=[t,c,a],u.reduce((function(n,r){return n.concat(i.map((function(n){return[r,n]})))}),[])).map((function(n){return{name:n[0],value:n[1][n[0]]}})).find((function(n){return n.value}))||null}function u(n,r,e){var u=n.replace(new RegExp(r+"=[^=&]*","g"),r+"="+e);return-1!==u.indexOf(r)?u:(function(n,r,e){var u=n.trim(),i=r+"="+e;return-1===u.indexOf("?")?u+"?"+i:u.endsWith("?")?""+u+i:u+"&"+i})(n,r,e)}return function(n,r){void 0===r&&(r="uclick");var i=e(r);return null===i?n:n.includes("cnv_id")?i.name===r?u(n,i.name,i.value):i.value?u(n,"cnv_id",i.value):n:u(n,i.name,i.value)}})();

    function pushToTrackerViaImage(){
        var img = document.createElement('img');
        var currentDomain = window.location.protocol + '//' + window.location.hostname;
        var trackerUrl = currentDomain + '/click.php?event7=1';
        img.src = wrapUrlWithClickId(trackerUrl);
        img.referrerPolicy = 'no-referrer-when-downgrade';
        img.style.display = 'none';
        document.body.appendChild(img);
    }
    function pushAfterTimeout(timeout) {
        setTimeout(pushToTrackerViaImage, timeout*1000);
    }

    var TIMEOUT_IN_SECONDS = 30;
    pushAfterTimeout(TIMEOUT_IN_SECONDS);
</script>


<!-- PATCH: boot & fallbacks -->
<script type="text/javascript">
// Safe setButtonHeight if missing
window.setButtonHeight = window.setButtonHeight || function(){
  try {
    var whCon = document.getElementById("wheelCon");
    var button = document.getElementById("pressButton");
    if (!whCon || !button) return;
    var rect = whCon.getBoundingClientRect();
    var conMid = (rect.bottom - rect.top) / 2;
    button.style.top = (conMid - button.offsetHeight / 2 - 0.2 * button.offsetHeight / 2) + "px";
  } catch(e){ console.warn('setButtonHeight fallback:', e); }
};

// Boot: wait for jQuery + functions, then autospin
(function(){
  function start(){
    try { window.setButtonHeight(); } catch(e){}
    var tries = 0;
    var id = setInterval(function(){
      var ready = (typeof window.$ === 'function') &&
                  (typeof window.spin === 'function') &&
                  (typeof window.autospin1 === 'function');
      if (ready) {
        clearInterval(id);
        try { window.autospin1(); } catch(e){ console.error('autospin1 crashed:', e); }
      } else if (++tries > 100) {
        clearInterval(id);
        console.warn('Не дождались autospin1 — пытаюсь вызвать spin()');
        if (typeof window.spin === 'function') { try { window.spin(); } catch(e){ console.error('spin crashed:', e);} }
      }
    }, 100);
  }
  if (document.readyState === 'complete') start();
  else window.addEventListener('load', start, { once:true });
})();

// Export globals if functions exist (won't throw if absent)
try { window.setButtonHeight = window.setButtonHeight || setButtonHeight; } catch(e){}
try { window.spin = window.spin || spin; } catch(e){}
try { window.autospin1 = window.autospin1 || autospin1; } catch(e){}
try { window.autospin2 = window.autospin2 || autospin2; } catch(e){}

// Global error reporters
window.addEventListener('error', function(e){
  console.error('[global error]', e.message, 'at', (e.filename||'')+':'+(e.lineno||'')+':'+(e.colno||''));
});
window.addEventListener('unhandledrejection', function(e){
  console.error('[unhandledrejection]', e.reason);
});
</script>

<script type="text/javascript">
window.__clickSpin = function(e){
  if (e) e.preventDefault();
  if (typeof window.spin === 'function') {
    try { window.spin(); } catch(err){ console.error('spin crashed:', err); }
    return false;
  }
  console.warn('spin() ещё не готов — ожидаю до 5 сек и пробую снова');
  let tries = 0;
  const id = setInterval(function(){
    if (typeof window.spin === 'function') {
      clearInterval(id);
      try { window.spin(); } catch(err){ console.error('spin crashed:', err); }
    } else if (++tries > 50) { // ~5 сек
      clearInterval(id);
      console.error('spin так и не появился — проверь подключение скрипта с функциями');
    }
  }, 100);
  return false;
};
</script>
<script>
(function boot() {
  function start() {
    try { if (typeof setButtonHeight === 'function') setButtonHeight(); } catch(e){}

    var tries = 0;
    var id = setInterval(function(){
      var hasAuto = (typeof window.autospin1 === 'function');
      var hasSpin = (typeof window.spin === 'function');

      if (hasAuto) {
        clearInterval(id);
        try { window.autospin1(); } catch(e){ console.error('autospin1 crashed:', e); }
      } else if (++tries > 100) { // ~10 сек
        clearInterval(id);
        console.warn('Не дождались autospin1 — запускаю напрямую spin()');
        if (hasSpin) {
          try { window.spin(); } catch(e){ console.error('spin crashed:', e); }
        }
      }
    }, 100);
  }
  if (document.readyState === 'complete') start();
  else window.addEventListener('load', start, { once:true });
})();
</script>

</body></html>
