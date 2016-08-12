$(document).ready(function() {
    /*
    $("#myTable").tablesorter({
        headers : {
            7 : {
                sorter : 'datumSorter'
            }
        }
    });
    */

    $(".datepicker").datepicker({dateFormat : 'dd.mm.yy'});

});

$.tablesorter.addParser({
    id : 'datumSorter',
    is : function(s){
        return false;
    },
    format : function(s) {
        var date = s.split('.');
        return new Date(date[2], date[1], date[0]).getTime();
    },
    type : 'text'
});

$("#new-offer-btn").click(function() {
    $("#shadow-box").fadeIn("fast");
    $("#new-offer-box").fadeIn("fast");
});

$(".close-btn-new").click(function() {
    $("#shadow-box").fadeOut("fast");
    $("#new-offer-box").fadeOut("fast");
});

$(".submit-btn").click( function() {

    var adresaPoziva   = $("#new-offer-box #input-adresa-poziva").val();
    var brojDana       = $("#new-offer-box #input-broj-dana").val();
    var brojPonude     = $("#new-offer-box #input-broj-ponude").val();
    var brojUcenika    = $("#new-offer-box #input-broj-ucenika").val();
    var nazivUstanove  = $("#new-offer-box #input-naziv-ustanove").val();
    var ciljPutovanja  = $("#new-offer-box #input-cilj-putovanja").val();
    var tipUstanove    = $("#new-offer-box #select-tip-ustanove").find(":selected").text();
    var vrijediDo      = $("#new-offer-box #input-vrijedi-do").val();
    var tipPonude      = $("#new-offer-box #select-tip-ponude").find(":selected").text();
    var idZupanija     = $("#new-offer-box #select-zupanija").find(":selected").val();
    var idTipaPonude   = $("#new-offer-box #select-tip-ponude").find(":selected").val();
    var idTipaUstanove = $("#new-offer-box #select-tip-ustanove").find(":selected").val();

    $.post("ajaxScripts/insertNewOffer.php",
        {
            adresaPoziva : adresaPoziva,
            brojDana : brojDana,
            brojPonude : brojPonude,
            brojUcenika : brojUcenika,
            nazivUstanove : nazivUstanove,
            ciljPutovanja : ciljPutovanja,
            tipUstanove : tipUstanove,
            vrijediDo : vrijediDo,
            tipPonude : tipPonude,
            idZupanija : idZupanija,
            idTipaPonude : idTipaPonude,
            idTipaUstanove : idTipaUstanove
        }, function(data) {
            $("#shadow-box").fadeOut("fast");
            $("#new-offer-box").fadeOut("fast");

            // yyyy-mm-dd -> dd.mm.yyyy
            // var datum = vrijediDo.substr(8,2) + "." + vrijediDo.substr(5,2) + "." + vrijediDo.substr(0,4);

            // Dodaj novu ponudu na kraj tablice
            $("#myTable tbody").append(
                '<tr data-zupanija="'+idZupanija+'" data-tipustanove="'+idTipaUstanove+'" data-tipponude="'+idTipaPonude+'">' +
                    '<td class="col-border col-broj-ponude">'+brojPonude+'</td>' +
                    '<td class="col-border col-ustanova">'+nazivUstanove+'</td>' +
                    '<td class="col-border col-cilj-putovanja"><a href="'+adresaPoziva+'" target="_blank">'+ciljPutovanja+'</a></td>' +
                    '<td class="col-border col-broj-dana">'+brojDana+'</td>' +
                    '<td class="col-border col-tip">'+tipPonude+'</td>' +
                    '<td class="col-border col-broj-ucenika">'+brojUcenika+'</td>' +
                    '<td class="col-border col-vrijedi-do">'+vrijediDo+'</td>' +
                    '<td class="col-border col-marker">' +
                        '<select onchange="updateRowMarker(this.value, '+data.lastId+')" id="'+data.lastId+'">' +
                            '<option value="1" selected>Novi poziv</option>' +
                            '<option value="2">Pregledan poziv</option>' +
                            '<option value="3">Za slanje ponuda</option>' +
                            '<option value="4">Ponuda poslana</option>' +
                            '<option value="5">Ponuda potvrđena</option>' +
                            '<option value="6">Ponuda odbijena</option>' +
                            '</select></td>' +
                    '<td class="col-edit"><button onclick="editOffer('+data.lastId+')">Uredi</button></td>' +
                '</tr>');
        });
});

$(".save-btn").click(function() {

    var id = $(".save-btn").attr("id");

    var adresaPoziva   = $("#edit-offer-box .input-adresa-poziva").val();
    var brojDana       = $("#edit-offer-box .input-broj-dana").val();
    var brojPonude     = $("#edit-offer-box .input-broj-ponude").val();
    var brojUcenika    = $("#edit-offer-box .input-broj-ucenika").val();
    var nazivUstanove  = $("#edit-offer-box .input-naziv-ustanove").val();
    var ciljPutovanja  = $("#edit-offer-box .input-cilj-putovanja").val();
    var tipUstanove    = $("#edit-offer-box .select-tip-ustanove").find(":selected").text();
    var vrijediDo      = $("#edit-offer-box .input-vrijedi-do").val();
    var tipPonude      = $("#edit-offer-box .select-tip-ponude").find(":selected").text();
    var idTipaPonude   = $("#edit-offer-box .select-tip-ponude").find(":selected").val();
    var idZupanija     = $("#edit-offer-box .select-zupanija").find(":selected").val();
    var idTipaUstanove = $("#edit-offer-box .select-tip-ustanove").find(":selected").val();

    $.post("ajaxScripts/editOffer.php",
        {
            id : id,
            adresaPoziva : adresaPoziva,
            brojDana : brojDana,
            brojPonude : brojPonude,
            brojUcenika : brojUcenika,
            nazivUstanove : nazivUstanove,
            ciljPutovanja : ciljPutovanja,
            tipUstanove : tipUstanove,
            vrijediDo : vrijediDo,
            tipPonude : tipPonude,
            idZupanija : idZupanija,
            idTipaPonude : idTipaPonude,
            idTipaUstanove : idTipaUstanove
        }, function(data) {
            $("#shadow-box").fadeOut("fast");
            $("#edit-offer-box").fadeOut("fast");
        });
});

$(".delete-btn").click(function() {
    var id = $(".save-btn").attr("id");

    $.post("ajaxScripts/deleteOffer.php", {
        id : id
    }, function() {
        $("#shadow-box").fadeOut("fast");
        $("#edit-offer-box").fadeOut("fast");
    });
});

function updateRowMarker(marker, id, userID) {
    // funkcija prima 'id' markera i 'id' ponude
    $.post("ajaxScripts/updateMarker.php",
        {
            userID : userID.toString(),
            idMarkera : marker,
            idPonude : id
        });
}

function editOffer(id) {
    // funkcija prima 'id' ponude za uredivanje

    // prosljedi 'id' ponude gumbu za spremanje
    $(".save-btn").attr("id", id);

    $.get("ajaxScripts/getOffer.php?id="+id, function(data) {
        // sva polja popuniti podacima

        $("#edit-offer-box .input-adresa-poziva").val(data.adresa_poziva);
        $("#edit-offer-box .input-broj-dana").val(data.broj_dana);
        $("#edit-offer-box .input-broj-ponude").val(data.broj_ponude);
        $("#edit-offer-box .input-broj-ucenika").val(data.broj_ucenika);
        $("#edit-offer-box .input-naziv-ustanove").val(data.naziv_ustanove);
        $("#edit-offer-box .input-vrijedi-do").val(data.vrijedi_do);
        $("#edit-offer-box .input-cilj-putovanja").val(data.cilj_putovanja);
        $("#edit-offer-box .select-tip-ponude").val(data.id_tipa_ponude);
        $("#edit-offer-box .select-zupanija").val(data.id_zupanije);
        $("#edit-offer-box .select-tip-ustanove").val(data.id_tipa_ustanove);

        $("#shadow-box").fadeIn("fast");
        $("#edit-offer-box").fadeIn("fast");
    });
}

$(".close-btn-edit").click(function() {
    $("#shadow-box").fadeOut("fast");
    $("#edit-offer-box").fadeOut("fast");
});

// FILTERI PONUDA
function filterPonuda() {

    var zupanije = $("#filter-zupanija").val();
    var ustanove = $("#filter-ustanova").val();
    var tipovi   = $("#filter-ponuda").val();

    if(zupanije == "0" && ustanove == "0" && tipovi == "0") {
        resetTable("");
    } else {
        $("#myTable tr").hide();
        $("#myTable tr:first").show();

		var string = '#myTable tbody tr';
		
		if(zupanije != '0') string += '[data-zupanija="'+ zupanije +'"]';
		if(ustanove != '0') string += '[data-tipustanove="'+ ustanove +'"]';
		if(tipovi   != '0') string += '[data-tipponude="'+ tipovi +'"]';
		
		$(string).show();
		
		var i = 1;
		$.each($(string), function() {
			$(this).find("td:first").text(i);
			i++;
		});
		
    }
}
// END FILTERI PONUDA

$("#new-user-btn").click(function() {
    $("#shadow-box").fadeIn("fast");
    $("#new-user-box").fadeIn("fast");
});

function editUser(userID) {
    // ukljući shadow-box, prikaži formu za korisnika, popuni formu podacima
    $("#shadow-box").fadeIn("fast");
    $("#edit-user-box").fadeIn("fast");
}

/*
$(".marker-item").click(function() {
    $(".marker-item").removeClass("active");
    $(this).addClass("active");
    $marker = $(this).text();

    $("#myTable tr").hide();
    $("#myTable tr:first").show();

    var i = 1;

    $.each($("#myTable tr"), function() {
        $row = $(this);
        $option = $row.find("option:selected");

        if($option.text() == $marker) {
            $row.find("td:first").text(i);
            $row.show();
            i++;
        }
    });
});
*/

// MARKERI, AJAX POZIV
$(".marker-item").click(function() {
$(".marker-item").removeClass("active");
$(this).addClass("active");
	
$marker = $(this).text();
var markerID = 1;
var userID = $("#marker-list").data("uid");
var archive = $("#marker-list").data("archive");
	
switch($marker) {
	case "Novi poziv":
		markerID = 1;
		break;
	case "Pregledan poziv":
		markerID = 2;
		break;
	case "Za slanje ponuda":
		markerID = 3;
		break;
	case "Ponuda poslana":
		markerID = 4;
		break;
	case "Ponuda potvrđena":
		markerID = 5;
		break;
	case "Ponuda odbijena":
		markerID = 6;
		break;
	default:
		markerID = 1;
	}
	
	$("#myTable tr:not(:first)").remove();
	
	// ajax poziv
	$.get("ajaxScripts/getTable.php?marker_id="+markerID+"&user_id="+userID+"&archive="+archive, 
		function(data) {
			
			var i = 1;
			if(data.length) {
				$.each(data, function(key, value) {
					
					$("#myTable tbody").append(
					'<tr data-zupanija="'+value.id_zupanije+'" data-tipustanove="'+value.id_tipa_ustanove+'" data-tipponude="'+value.id_tipa_ponude+'">' +
						'<td class="col-border col-redni-broj">'+i+'</td>' +
						'<td class="col-border col-broj-ponude">'+value.broj_ponude+'</td>' +
						'<td class="col-border col-ustanova">'+value.naziv_ustanove+'</td>' +
						'<td class="col-border col-cilj-putovanja"><a href="'+value.adresa_poziva+'" target="_blank">'+value.cilj_putovanja+'</a></td>' +
						'<td class="col-border col-broj-dana">'+value.broj_dana+'</td>' +
						'<td class="col-border col-tip">'+value.tip_ponude+'</td>' +
						'<td class="col-border col-broj-ucenika">'+value.broj_ucenika+'</td>' +
						'<td class="col-border col-vrijedi-do">'+value.vrijedi_do+'</td>' +
						'<td class="col-border col-marker">' +
							'<select onchange="updateRowMarker(this.value, '+value.id+', '+userID+')" id="'+value.id+'">' +
								'<option value="1" '+ (value.id_markera == "1"?"selected":"") +'>Novi poziv</option>' +
								'<option value="2" '+ (value.id_markera == "2"?"selected":"") +'>Pregledan poziv</option>' +
								'<option value="3" '+ (value.id_markera == "3"?"selected":"") +'>Za slanje ponuda</option>' +
								'<option value="4" '+ (value.id_markera == "4"?"selected":"") +'>Ponuda poslana</option>' +
								'<option value="5" '+ (value.id_markera == "5"?"selected":"") +'>Ponuda potvrđena</option>' +
								'<option value="6" '+ (value.id_markera == "6"?"selected":"") +'>Ponuda odbijena</option>' +
								'</select></td>' +
						'<td class="col-edit"><button onclick="editOffer('+value.id+')">Uredi</button></td>' +
					'</tr>');
					
					i++;
				});
			}
		}
	);
});


function resetFilters() {
    $("#filter-ustanova").val("0");
    $("#filter-zupanija").val("0");
    $("#filter-ponuda").val("0");
}


$("input[type=search]").keypress(function(e) {
	
	if(e.which == 13) {
		searchTable($(this).val());
	}
});

function searchTable(str) {

    if(str.length > 0)
        resetFilters();

    str = str.toLowerCase();

    $("#myTable tr").each(function(index) {
        if (index != 0) {

            $row = $(this);

            var brojPonude = $row.find("td:nth(1)").text();
            var nazivUstanove = $row.find("td:nth(2)").text();
            var ciljPutovanja = $row.find("td:nth(3)").text();
            var brojDana = $row.find("td:nth(4)").text();
            var tipPonude = $row.find("td:nth(5)").text();
            var brojUcenika = $row.find("td:nth(6)").text();
            var vrijediDo = $row.find("td:nth(7)").text();


            if ( brojPonude.toLowerCase().indexOf(str) != -1 ||
                 nazivUstanove.toLowerCase().indexOf(str) != -1 ||
                 ciljPutovanja.toLowerCase().indexOf(str) != -1 ||
                 brojDana.indexOf(str) != -1 ||
                 tipPonude.toLowerCase().indexOf(str) != -1 ||
                 brojUcenika.indexOf(str) != -1 ||
                 vrijediDo.indexOf(str) != -1 ) {
                $(this).show();
            }
            else {
                $(this).hide();
            }
        }
    });
}

function resetTable(str) {
    if(str.length === 0) {
        $("#myTable tr:not(:first)").each(function() {
            $(this).show();
        });
    }
}

$("#forgot-pass-click").click(function() {
	$("#forgot-pass-info").toggle();
});