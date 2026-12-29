// NewDate
new Date().getFullYear();
var newDate = new Date();
var copyright = document.getElementById("copyright");

const copyrightFooter = `Copyright © ${new Date().getFullYear()} Prefic S.R.L. - Todos los derechos reservados`;

copyright.innerHTML = copyrightFooter;