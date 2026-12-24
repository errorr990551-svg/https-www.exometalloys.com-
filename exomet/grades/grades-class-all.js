let proCard = document.querySelectorAll(".products-card");
let proDetail = document.querySelectorAll(".products-detail");
let proPage = document.querySelector("#products-page");

for (let i = 0; i < proCard.length; i++) {
  proCard[i].addEventListener("mouseenter", function(){
    proPage.className = "products-page-2";
    for (let j = 0; j < proDetail.length; j++) {
      proDetail[j].style = "opacity: 0; pointer-events: none;";
    }
    proDetail[i].style = "opacity: 1; pointer-events: inherit;";
  });
}


//自动填充

function tagDel(x) {
  y = x.innerHTML.replace(/<[^<]+>/g, '').replace(/\s+/g, ' ').replace(/(\r\n|\n|\r)/gm, "").trim();
  return y;
}

let bigContactBtn = document.querySelector(".contactbutton");
let smallContactBtn = document.querySelectorAll(".contactbutton-2");
let mainTitle = document.querySelector(".grade-div-1 > h1");
let proTitle = document.querySelectorAll(".products-main > p");
let asideSubject = document.querySelector("#aside-subject");

bigContactBtn.addEventListener("click", () => {
  asideSubject.value = tagDel(mainTitle);
});
if (smallContactBtn !== null) {
  for (let i = 0; i < smallContactBtn.length; i++) {
    smallContactBtn[i].addEventListener("click", () => {
      asideSubject.value = tagDel(proTitle[i]);
    });
  }
}

let footerSubject = document.querySelector("#footer-subject");
if (footerSubject) footerSubject.value = tagDel(mainTitle);