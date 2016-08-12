
$(document).ready(function() {
    $(".datepicker").datepicker({dateFormat : 'dd.mm.yy.'});
    $("#myTable").tablesorter();
	
	// $(".marker-item:first").trigger("click");
});

/*
$(".marker-item").click(function() {
	$(".marker-item").removeClass("active");
    $(this).addClass("active");
    $marker = $(this).text();

    $("#myTable tr").hide();
    $("#myTable tr:first").show();
	
	$.each($("#myTable tr"), function() {
        $row = $(this);
		$date = $row.find(".col-vrijedi-do").text();
		
		if($marker == "Aktivni") {
			$dateNow = new Date();
			$dateUser = new Date($date.substr(6,4)+"-"+$date.substr(3,2)+"-"+$date.substr(0,2));
			if($dateUser >= $dateNow) {
				$row.show();
			}
		} else if($marker == "Neaktivni") {
			$dateNow = new Date();
			$dateUser = new Date($date.substr(6,4)+"-"+$date.substr(3,2)+"-"+$date.substr(0,2));
			console.log($dateUser);
			if($dateUser < $dateNow) {
				$row.show();
			}
		}
    });
});
*/

$("#new-user-btn").click(function() {
    $("#shadow-box").fadeIn("fast");
    $("#new-user-box").fadeIn("fast");

    $("#zupanije-trigger").trigger("click");
    $("#ustanove-trigger").trigger("click");
    $("#ponude-trigger").trigger("click");
});

$(".close-btn-new").click(function() {
    $("#shadow-box").fadeOut("fast");
    $("#new-user-box").fadeOut("fast");
});

$(".close-btn-edit").click(function() {
    $("#shadow-box").fadeOut("fast");
    $("#edit-user-box").fadeOut("fast");
});

$("#zupanije-trigger").click(function() {
    if($("#zupanije-trigger").is(":checked")) {
        $(".zupanije-checkbox").prop("checked", true);
    } else {
        $(".zupanije-checkbox").prop("checked", false);
    }
});

$("#ustanove-trigger").click(function() {
    if($("#ustanove-trigger").is(":checked")) {
        $(".ustanove-checkbox").prop("checked", true);
    } else {
        $(".ustanove-checkbox").prop("checked", false);
    }
});

$("#ponude-trigger").click(function() {
    if($("#ponude-trigger").is(":checked")) {
        $(".ponude-checkbox").prop("checked", true);
    } else {
        $(".ponude-checkbox").prop("checked", false);
    }
});


$(".submit-btn").click(function() {

    var korisnickoIme = $("#new-user-box #input-korisnicko-ime").val();
    var lozinka       = $("#new-user-box #input-lozinka").val();
    var naziv         = $("#new-user-box #input-naziv").val();
    var email         = $("#new-user-box #input-email").val();
    var telefon       = $("#new-user-box #input-telefon").val();
    var vrijediDo     = $("#new-user-box #input-korisnik-vrijedi-do").val();
    var admin         = ($("#new-user-box #input-admin").is(":checked")? 1 : 0);

    var zupanije = new Array();
    var tipoviUstanova = new Array();
    var tipoviPonuda = new Array();

    for(var i = 1; i <= 27; i++) {
        if(i == 2 || i == 5 || i == 6 || i == 7 || i == 8 || i == 11) continue;
        if($("#new-user-box #input-zupanije-" + i).is(":checked")) zupanije[zupanije.length] = i;
    }

    for(var i = 1; i <= 6; i++) {
        if($("#new-user-box #input-ustanove-" + i).is(":checked")) tipoviUstanova[tipoviUstanova.length] = i;
    }

    for(var i = 1; i <= 8; i++) {
        if($("#new-user-box #input-ponude-" + i).is(":checked")) tipoviPonuda[tipoviPonuda.length] = i;
    }

    var json_zupanije = JSON.stringify(zupanije);
    var json_ustanove = JSON.stringify(tipoviUstanova);
    var json_ponude   = JSON.stringify(tipoviPonuda);

    $.ajax({
        url: "ajaxScripts/insertNewUser.php",
        method: "POST",
        dataType: "json",
        data: {
            korisnickoIme : korisnickoIme,
            lozinka : lozinka,
            naziv : naziv,
            email : email,
            telefon : telefon,
            vrijediDo : vrijediDo,
            admin : admin,
            zupanije : json_zupanije,
            ustanove : json_ustanove,
            ponude : json_ponude
        },
        success: function(data) {

            $("#shadow-box").fadeOut("fast");
            $("#new-user-box").fadeOut("fast");

            $("#myTable tbody").append
            (
                '<tr>' +
                    '<td class="col-border col-id">'+ data.lastId +'</td>' +
                    '<td class="col-border col-korisnicko-ime">'+ korisnickoIme +'</td>' +
                    '<td class="col-border col-naziv-ustanove">'+ naziv +'</td>' +
                    '<td class="col-border col-email">'+ email +'</td>' +
                    '<td class="col-border col-vrijedi-do">'+ vrijediDo +'</td>' +
                    '<td class="col-border col-admin">'+ (admin == 1 ? 'Da' : 'Ne') +'</td>' +
                    '<td class="col-edit"><button onclick="editUser('+ data.lastId +')">Uredi</button></td>' +
                '</tr>'
            );

        },
        error: function(jqXHR, textStatus, errorThrown) {
            alert("Error, status = " + textStatus + ", " +
                "error thrown: " + errorThrown
            );
        }
    });

});

function editUser(userID) {
    // ukljući shadow-box, prikaži formu za korisnika, popuni formu podacima
    $(".save-btn").attr("id", userID);
    $(".delete-btn").attr("id", userID);

    $.ajax({
        url: "ajaxScripts/getUser.php?id=" + userID,
        method: "GET",
        dataType: "json"
    }).done(function(data) {

        $("#edit-user-box #input-korisnicko-ime").val(data.korisnickoIme);
        $("#edit-user-box #input-lozinka").val("");
        $("#edit-user-box #input-naziv").val(data.naziv);
        $("#edit-user-box #input-email").val(data.email);
        $("#edit-user-box #input-telefon").val(data.telefon);
        $("#edit-user-box #input-korisnik-vrijedi-do").val(data.vrijediDo);
        $("#edit-user-box #input-admin").prop("checked", (data.admin==1 ? true : false));


        for(var i = 1; i <= 27; i++) {
            if(i == 2 || i == 5 || i == 6 || i == 7 || i == 8 || i == 11) continue;
            $("#edit-user-box #input-zupanije-" + i).prop("checked", false);
        }

        // postavljanje checkboxa
        for(var i = 0; i < data.zupanije[0].length; i++) {
            $("#edit-user-box #input-zupanije-" + data.zupanije[0][i]).prop("checked", true);
        }
        //

        for(var i = 1; i <= 6; i++) {
            $("#edit-user-box #input-ustanove-" + i).prop("checked", false);
        }
        for(var i = 0; i < data.ustanove[0].length; i++) {
            $("#edit-user-box #input-ustanove-" + data.ustanove[0][i]).prop("checked", true);
        }

        for(var i = 1; i <= 8; i++) {
            $("#edit-user-box #input-ponude-" + i).prop("checked", false);
        }
        for(var i = 0; i < data.ponude[0].length; i++) {
            $("#edit-user-box #input-ponude-" + data.ponude[0][i]).prop("checked", true);
        }

        $("#shadow-box").fadeIn("fast");
        $("#edit-user-box").fadeIn("fast");
    }).error(function(jqXHR, textStatus, errorThrown) {
        alert(jqXHR + "\n" + textStatus + "\n" + errorThrown);
    });

}

$(".delete-btn").click(function() {

    var id = $(".delete-btn").attr("id");

    $.ajax({
        url: "ajaxScripts/deleteUser.php",
        method: "POST",
        data: {id : id},
        success: function() {
            $("#shadow-box").fadeOut("fast");
            $("#edit-user-box").fadeOut("fast");
        }
    });
});

$(".save-btn").click(function() {

    var id = $(".save-btn").attr("id");

    var korisnickoIme = $("#edit-user-box #input-korisnicko-ime").val();
    var lozinka       = $("#edit-user-box #input-lozinka").val();
    var naziv         = $("#edit-user-box #input-naziv").val();
    var email         = $("#edit-user-box #input-email").val();
    var telefon       = $("#edit-user-box #input-telefon").val();
    var vrijediDo     = $("#edit-user-box #input-korisnik-vrijedi-do").val();
    var admin         = ($("#edit-user-box #input-admin").is(":checked")? 1 : 0);

    var zupanije = new Array();
    var tipoviUstanova = new Array();
    var tipoviPonuda = new Array();

    for(var i = 1; i <= 27; i++) {
        if(i == 2 || i == 5 || i == 6 || i == 7 || i == 8 || i == 11) continue;
        if($("#edit-user-box #input-zupanije-" + i).is(":checked")) zupanije[zupanije.length] = i;
    }

    for(var i = 1; i <= 6; i++) {
        if($("#edit-user-box #input-ustanove-" + i).is(":checked")) tipoviUstanova[tipoviUstanova.length] = i;
    }

    for(var i = 1; i <= 8; i++) {
        if($("#edit-user-box #input-ponude-" + i).is(":checked")) tipoviPonuda[tipoviPonuda.length] = i;
    }

    var json_zupanije = JSON.stringify(zupanije);
    var json_ustanove = JSON.stringify(tipoviUstanova);
    var json_ponude   = JSON.stringify(tipoviPonuda);


    $.ajax({
        url: "ajaxScripts/editUser.php",
        method: "POST",
        dataType: "json",
        data: {
            id : id,
            korisnickoIme : korisnickoIme,
            lozinka : lozinka,
            naziv : naziv,
            email : email,
            telefon : telefon,
            vrijediDo : vrijediDo,
            admin : admin,
            zupanije : json_zupanije,
            ustanove : json_ustanove,
            ponude : json_ponude
        },
        success: function() {
            $("#shadow-box").fadeOut("fast");
            $("#edit-user-box").fadeOut("fast");
        },
        error: function(jqXHR, txtMsg, thrown) {
            alert(jqXHR + "\n" + txtMsg + "\n" + thrown);
        }
    });

});

function searchTable(str) {

    if(str.length > 0)
        resetFilters();

    str = str.toLowerCase();

    $("#myTable tr").each(function(index) {
        if (index != 0) {

            $row = $(this);

            var id = $row.find("td:first").text();
            var korisnicko = $row.find("td:nth(1)").text();
            var naziv = $row.find("td:nth(2)").text();
            var email = $row.find("td:nth(3)").text();
            var vrijediDo = $row.find("td:nth(5)").text();


            if ( id.toLowerCase().indexOf(str) != -1 ||
                korisnicko.toLowerCase().indexOf(str) != -1 ||
                naziv.toLowerCase().indexOf(str) != -1 ||
                email.indexOf(str) != -1 ||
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
        $("#myTable tr").each(function() {
            $(this).show();
        });
    }
}

$("#forgot-pass-click").click(function() {
    $("#forgot-pass-info").toggle();
});