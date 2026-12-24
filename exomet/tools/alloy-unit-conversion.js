let strengthForm = document.querySelectorAll("#strength-form > .calc-form");
let dimensionForm = document.querySelectorAll("#dimension-form > .calc-form");
let weightForm = document.querySelectorAll("#weight-form > .calc-form");



let arr1 = [1, 145.037743897, 0.145037743897];
let arr2 = [1, 0.0393700787402, 0.0032808];
let arr3 = [1, 0.001, 2.20462262185];




let bookmarkOut = 0;
let bookmark = document.querySelector("#bookmark");
bookmark.addEventListener("mouseenter", () => {
	bookmark.style.opacity = 0;
	bookmark.style.pointerEvents = "none";
	bookmarkOut = 1;
});

function calc(i, j, arr, mode, num) {
	for (let k = 0; k < mode.length; k++) {
		if (j != k) {
			mode[k].value = (mode[j].value / arr[j] * arr[k]).toFixed(num);
			if (mode[k].value == "NaN") {
				mode[k].value = "-";
			}
			if (mode[k].value == "0" && mode[j].value == "") {
				mode[k].value = "";
			}
		}
	}
	if (bookmarkOut == 0) {
		bookmark.style.opacity = 1;
		bookmark.style.pointerEvents = "inherit";
	}
}

for (let i = 0; i < strengthForm.length; i++) {
	let formAll = strengthForm[i].querySelectorAll("input");
	for (let j = 0; j < formAll.length; j++) {
		formAll[j].addEventListener("input", () => {
			calc(i, j, arr1, formAll, 0);
		})
	}
}
for (let i = 0; i < dimensionForm.length; i++) {
	let formAll = dimensionForm[i].querySelectorAll("input");
	for (let j = 0; j < formAll.length; j++) {
		formAll[j].addEventListener("input", () => {
			calc(i, j, arr2, formAll, 2);
		})
	}
}
for (let i = 0; i < weightForm.length; i++) {
	let formAll = weightForm[i].querySelectorAll("input");
	for (let j = 0; j < formAll.length; j++) {
		formAll[j].addEventListener("input", () => {
			calc(i, j, arr3, formAll, 2);
		})
	}
}




let hardnessName = ["HRC", "HRB", "HV", "HBS"];
let hardness = [
	["50", "-", "513", "479"],
	["48", "-", "481", "450"],
	["46", "-", "452", "425"],
	["44", "-", "427", "403"],
	["42", "-", "404", "382"],
	["40", "-", "382", "363"],
	["38", "-", "362", "346"],
	["36", "-", "344", "329"],
	["34", "-", "326", "313"],
	["32", "106", "309", "298"],
	["28.5", "104", "285", "275"],
	["25.5", "102", "266", "258"],
	["22.5", "100", "248", "241"],
	["20", "98", "234", "228"],
	["17", "96", "220", "215"],
	["14.5", "94", "209", "204"],
	["12", "92", "198", "194"],
	["9", "90", "188", "184"],
	["6.5", "88", "179", "176"],
	["4", "86", "171", "168"],
	["2", "84", "164", "161"],
	["-", "82", "157", "155"],
	["-", "80", "151", "149"],
	["-", "78", "145", "144"],
	["-", "76", "140", "139"],
	["-", "74", "135", "134"],
	["-", "72", "130", "129"],
	["-", "70", "126", "125"],
	["-", "68", "122", "121"],
	["-", "66", "119", "118"],
	["-", "64", "115", "114"],
	["-", "62", "112", "111"],
	["-", "60", "108", "108"],
	["-", "58", "106", "106"],
	["-", "56", "103", "103"],
	["-", "54", "100", "100"],
	["-", "52", "98", "98"],
	["-", "50", "95", "95"],
	["-", "48", "93", "93"],
	["-", "46", "91", "91"],
	["-", "44", "89", "89"],
	["-", "42", "87", "87"],
	["-", "40", "85", "85"],
	["-", "38", "83", "83"],
	["-", "36", "81", "81"],
	["-", "34", "79", "79"],
	["-", "32", "78", "78"],
	["-", "30", "77", "77"],
];


let hardnessArea = document.querySelectorAll(".calc-form-2");
let hardnessChoose = document.querySelector("#hardness-choose");
let hardnessArea2 = document.querySelectorAll("#hardness-choose > div");
let iSave = 0;
let jSave = 0;
function hardnessArr(index, content) {
	for (let i = 0; i < hardness.length; i++) {
		if (hardness[i][index] == content) {
			return hardness[i];
		}
	}
}
for (let i = 0; i < hardnessArea.length; i++) {
	let hardnessBtn = hardnessArea[i].querySelectorAll("div");
	for (let j = 0; j < hardnessBtn.length; j++) {
		hardnessBtn[j].addEventListener("click", () => {
			hardnessChoose.className = "";
			for (let k = 0; k < hardnessArea2.length; k++) {
				hardnessArea2[k].className = "invisible";
			}
			hardnessArea2[j].className = "";
			iSave = i;
			jSave = j;
		})
	}
}
for (let i = 0; i < hardnessArea2.length; i++) {
	let hardnessBtn2 = hardnessArea2[i].querySelectorAll("div");
	for (let j = 0; j < hardnessBtn2.length; j++) {
		hardnessBtn2[j].addEventListener("click", () => {
			let hardnessBtn = hardnessArea[iSave].querySelectorAll("div");
			hardnessChoose.className = "invisible";
			for (let k = 0; k < hardnessBtn.length; k++) {
				console.log(11);
				hardnessBtn[k].innerHTML = hardnessArr(jSave, hardnessBtn2[j].innerHTML)[k] + " " + hardnessName[k];
				hardnessBtn[k].style.color = "#111827";
			}
			if (bookmarkOut == 0) {
				bookmark.style.opacity = 1;
				bookmark.style.pointerEvents = "inherit";
			}
		})
	}
}