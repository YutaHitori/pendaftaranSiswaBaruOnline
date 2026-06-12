<?php
if (basename(__FILE__) == basename($_SERVER['SCRIPT_FILENAME'])) {
    session_start();
    $_SESSION['msg'] = "<h3>WARNING!</h3>Unauthorized";
    header("Location: index.php");
    exit;
}
?>
<style>
:root {
    --red: #F6D6D6;
    --yel: #F6F7C4;
    --gre: #A1EEBD;
    --blu: #7BD3EA;
    --whi: #F8F8F8;
}

* {
    /* border: solid; */
    margin: 0;
    font-family: Sans-serif;
    user-select: none;
}

td, th, h1, h3, b, strong, li, p {
    user-select: text !important;
}

html {
    height: 100%;
    scrollbar-width: none;
}

body {
    background-color: var(--whi);
    position: relative;
    min-height: 100%;
    width: 430px;
}

@media (min-width: 700px) {
    html { scrollbar-width: normal; }
}

header {
    position: fixed;
    background-color: var(--blu);
    display: flex;
    height: 52px;
    width: 100%;
    width: 430px;
    z-index: 2;
}

.scrollview {
    display: flex;
    flex-direction: column;
    position: relative;
    gap: 24px;
    padding: 24px;
    padding-top: 76px;
}

#icon {
    height: 100%;
    margin: 0 12px;
}

a:not(#ns) {
    text-decoration: none;
    color: black;
}

nav {
    display: flex;
    align-items: center;
}

nav a {
    color: var(--yel) !important;
    padding: 0 12px;
}

nav + nav {
    margin-left: auto;
    margin-right: 12px;
}

h1 {
    text-align: center;
    padding: 12px;
}

.elevated h1 {
    background: var(--blu);
    margin: -16px -20px 0;
    border-radius: 12px 12px 0 0;
}

.window {
    /* border: none; */
    padding: 16px 20px;
    border-radius: 12px;
    background: white;
}

.elevated {
    box-shadow: 0 0 6px rgba(0,0,0,0.2);
}

#form {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

input[type=checkbox], input[type=radio] {
    display: none;
}

.spanCheck {
    font-size: 86%;
}

.spanCheck span {
    display: inline-block;
    width: 18px; height: 18px;
    font-size: 160%;
    border-radius: 50%;
    background: var(--yel);
    vertical-align: middle;
    line-height: 13px;
    text-indent: 2px;
    margin: 5px 6px;
    box-shadow: 0 0 6px #00000050;
}

input:not([type=submit],[type=file],[type=checkbox]), select {
    border: 1px solid;
    padding: 0 8px;
    border-radius: 8px;
    height: 32px;
    box-shadow: 0 0 6px rgba(0,0,0,0.2);
}

/* label {
    margin-bottom: -10px;
} */

input[type=submit], #export {
    display: inline-block;
    margin-left: auto;
    border-radius: 12px;
    padding: 6px 14px;
    border: none;
    background: var(--gre);
    font-size: 100%;
    box-shadow: 0 0 6px #00000050;
}

#copyright {
    font-size: 72%;
    height: 24px;    
}

#copyright p {
    position: absolute;
    bottom: 0;
    padding: 24px 0;
    line-height: 24px;
    text-align: center;
    width: calc(100% - 48px);
}

section#copyright p {
    width: 100%;
}

table {
    width: 100%;
    border-spacing: 0;
}
.statprof td {
    min-width: 128px;
}
.statprof td + td {
    width: 100%;
}

form img {
    background: #fafafa;
    position: absolute;
    bottom: 42px;
    left: 14px;
    opacity: 0;
    max-width: 83.4%;
    max-height: 320px;
    transition: .4s ease-in-out;
    box-shadow: 0 0 12px rgba(0, 0, 0, 0.4);
    border-radius: 12px;
    width: 0;
}

#previewHover {
    position: relative;
}

body:has(#previewHover:hover, #previewHover p:hover) .window img {
    opacity: 0.8 !important;
    width: 100%;
    padding: 16px;
}

.statprof table img {
    max-width: 225px;
    max-height: 320px;
}

a img {
    max-width: 128px;
    max-height: 256px;
    transition: 0.6s;
}

a img:hover {
    box-shadow: 0 0 8px rgba(0,0,0,0.6);
}

#sortfilter label:not([for=sort]) {
    padding: 4px 10px;
    border-radius: 24px;
    background: var(--yel);
    box-shadow: 0 0 6px rgba(0,0,0,0.2);
}

#sortfilter .overflow {
    padding: 8px 4px;
    display: flex;
    align-items: center;
    scrollbar-width: none;
    gap: 8px;
}

#sort {
    width: calc(100% - 60px);
}

#sortfilter input:checked +label {
    background: var(--gre);
}

.overflow {
    overflow-x: scroll;
}

.overflow table {
    min-width: 720px;
    font-size: 90%;
    margin: 8px 0;
}

.overflow td , th {
    vertical-align: top;
    padding: 8px 8px;
}

.overflow td:not(#address , #date) {
    white-space: nowrap;
}

td#address {
    min-width: 140px;
}

select[name=status] {
    min-width: 100px;
    width: 100%;
}

#pageButton:has(.page) {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-top: 12px;
    gap: 8px;
}

label.page , label.fpage , label.jpage{
    height: 28px; width: 28px;
    border-radius: 50px;
    text-align: center;
    line-height: 30px;
}

label.page {
    background: var(--yel);
    box-shadow: 0 0 6px rgba(0, 0, 0, 0.2); 
}

input:checked + label.page {
    background: var(--gre);
    padding: 10px;
}

label#n-2 { padding: 3px; }
label#n-1 { padding: 5px; }
label#n1 { padding: 5px; }
label#n2 { padding: 3px; }

label.fpage {
    opacity: 0;
}

#verify input[type=text] {
    width: calc(100% - 104px);
}

#verify div {
    display: flex;
}

.Abutton {
    padding: 8px 18px;
    border-radius: 24px;
    background: var(--yel);
    box-shadow: 0 0 6px rgba(0,0,0,0.2);
    margin: 0 6px; 
}

[type=checkbox] + label:hover, [type=radio] + label:hover, [type=submit]:hover, select:hover {
    cursor: pointer;
    filter: contrast(1.25);
}

.center-block {
    display: block;
    width: fit-content;
    margin: 16px auto;
}

.center {
    margin-top: 128px auto;
}

.errMsg {
    color: red;
}

.pending {
    color: orange;
}

.accepted {
    color: green;
}

.alternative {
    color: yellow;
}

.declined {
    color: red;
}

.notif {
    position: fixed;
    width: calc(430px - 54px);
    /* width: calc(100% - 54px); */
    top: -48px;
    left: 0;
    padding: 8px 12px;
    margin: 0 16px;
    border-radius: 20px;
    background: var(--yel);
    animation: notif 1.6s .25s alternate 2;
    box-shadow: 0 0 8px #00000040;
    cursor: pointer;
    z-index: 1;
}

@keyframes notif {
    36% { top: 70px; }
    to { top: 70px; }
}
</style>