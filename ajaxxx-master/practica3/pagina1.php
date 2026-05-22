<?php

// Comprueba el código del signo recibido por GET y devuelve su descripción e imagen

if ($_GET['cod'] == 1) {
    // Signo 1: Àries
    echo "<strong>Àries:</strong> Avui els canvis seran físics, personals, de caràcter. Et sentiràs impulsiu i prendràs iniciatives. Període on consideraràs unir-te a agrupacions de beneficència, o d'ajuda als altres.<br/><br/><img alt='' src='./img/aries.jpg'>";
}
if ($_GET['cod'] == 2) {
    // Signo 2: Taure
    echo "<strong>Taure:</strong> Avui els canvis seran privats, íntims. Records. Ajuda, solidaritat. Assumptes en llocs de retir. El teu cònjuge pot aportar bon estatus a la teva vida o suport a la teva professió.<br/><br/><img alt='' src='./img/tauro.jpg'>";
}
if ($_GET['cod'] == 3) {
    // Signo 3: Gèmini
    echo "<strong>Gèmini:</strong> Els assumptes d'avui tenen a veure amb les amistats, les reunions, les activitats amb ells. Dia esperançat, il·lusions. Molta energia sexual i força emocional. Desitjos difícils de controlar.<br/><br/><img alt='' src='./img/geminis.jpg'>";
}
if ($_GET['cod'] == 4) {
    // Signo 4: Càncer
    echo "<strong>Càncer:</strong> Aquest dia la professió i les relacions amb superiors i amb la teva mare seran importants. Activitat en relació amb aquests temes. Moments positius amb companys de feina. Activitat laboral agradable.<br/><br/><img alt='' src='./img/cancer.jpg'>";
}
if ($_GET['cod'] == 5) {
    // Signo 5: Lleó
    echo "<strong>Lleó:</strong> Aquest dia els estudis, els viatges, l'estranger i l'espiritualitat seran les coses importants. Pensaments, religió i filosofia també. Vivències kàrmiques de l'època et fan responsable prenent decisions.<br/><br/><img alt='' src='./img/leo.jpg'>";
}
if ($_GET['cod'] == 6) {
    // Signo 6: Verge
    echo "<strong>Verge:</strong> Per aquest dia pren importància la teva vida sexual, potser pors, temes legals, judicis o herències. Experiències estranyes. Hi ha karma de prova durant aquest període a la teva part psicològica, generant-se alguns replanteigs.<br/><br/><img alt='' src='./img/virgo.jpg'>";
}
if ($_GET['cod'] == 7) {
    // Signo 7: Balança
    echo "<strong>Balança:</strong> Avui tota cosa té a veure amb la teva parella, també amb socis, amb la gent o el públic. Ells seran el més important del dia. Guanys a través d'especulacions o del joc. Activitats vocacionals artístiques.<br/><br/><img alt='' src='./img/libra.jpg'>";
}
if ($_GET['cod'] == 8) {
    // Signo 8: Escorpió
    echo "<strong>Escorpió:</strong> Avui tot assumpte té a veure amb temes de feina i de salut. Para atenció a tots dos. Experiències diverses amb companys. Durant aquest període tindràs molts recursos per guanyar diners.<br/><br/><img alt='' src='./img/escorpio.jpg'>";
}
if ($_GET['cod'] == 9) {
    // Signo 9: Sagitari
    echo "<strong>Sagitari:</strong> Durant aquest dia es viuran canvis en relació als festejos o als fills. Creativitat, activitat, diversions i sortides. Període de trobades amb persones o situacions que t'impressionen.<br/><br/><img alt='' src='./img/sagitario.jpg'>";
}
if ($_GET['cod'] == 10) {
    // Signo 10: Capricorn
    echo "<strong>Capricorn:</strong> Els canvis del dia tenen a veure amb casa teva, amb la convivència i amb el pare. Assumptes relatius al caràcter en la convivència. El karma de responsabilitat d'aquests moments t'acostarà al món del que és desconegut, molta maduresa i contacte amb el més enllà.<br/><br/><img alt='' src='./img/capricornio.jpg'>";
}
if ($_GET['cod'] == 11) {
    // Signo 11: Aquari
    echo "<strong>Aquari:</strong> Avui tot assumpte té a veure amb l'entorn immediat, els germans i els veïns, amb la comunicació, els viatges curts o trasllats freqüents. Parlar i traslladar-se serà important avui. Mentalitat i idees actives.<br/><br/><img alt='' src='./img/acuario.jpg'>";
}
if ($_GET['cod'] == 12) {
    // Signo 12: Peixos
    echo "<strong>Peixos:</strong> Durant aquest dia es viuran canvis a l'economia, moviments en els ingressos, negocis, valors. Moments de gran força i decisió professionals, buscaràs el lideratge.<br/><br/><img alt='' src='./img/piscis.jpg'>";
}
?>
