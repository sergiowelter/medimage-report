 
var url     = window.location.href;
var urlx    = url.split('tkn=');
var token   = urlx[1];
var tokn    = '';
var study   = '';
var numb    = '';
var ip      = '';
var portal  = '';
var year    = '';
var month   = '';
var exam    = '';
var img     = '';
var i       = 1;
var files   = 0;
var imgs    = '';
var jsn     = '';
var dir     = '';



window.addEventListener("load", function () {
    $(document).ready(function () {
        carrega();

    });
});



function carrega() {
    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.readyState === XMLHttpRequest.DONE) {
            if (request.status === 200) {
                
                tokn = JSON.parse(request.response);
                if (tokn.Infos[0].status == "OK") {
                    
                    if ((tokn.Infos[0].sel == "0")){
                        console.log(tokn.Infos[0].dir);
                        dir     = tokn.Infos[0].dir
                        count();
                    }else{
                        dir     = tokn.Infos[0].dir;
                        ip      = tokn.Infos[0].ip;
                        portal  = tokn.Infos[0].portal;
                        console.log(portal);
                        open();
                        
                    }
                    
                }else{
                    console.log('erro');
                }
            }
        }
    };
    request.open('GET', "carrega.php?tkn=" + token);
    request.send();
}

function open(){
    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.readyState === XMLHttpRequest.DONE) {
            if (request.status === 200){
                
                jsn = JSON.parse(request.response);
                
                count();
            }else{
                document.location.reload();
                
            }
        }
    };
    request.open('GET', 'openj.php?tkn=' + token + '&dir=' + dir );
    request.send();
}

function count() {
    console.log('count');
    if (tokn.Infos[0].status == 'NOT') {
        console.log('not');
        document.location.reload();
    } else {
        console.log('yes');
        var td = "";
        $('#combo').empty();

        combo     = '<table class="table table-image"><tr>';
        files     = tokn.Infos[0].file;
        var resto = files % 3;
        var x     = 0;
        ip        = tokn.Infos[0].ip;
        portal    = tokn.Infos[0].portal;
        year      = tokn.Infos[0].year;
        month     = tokn.Infos[0].month;
        exam      = tokn.Infos[0].exam;
        study     = tokn.Infos[0].study;
        imgs      = tokn.Infos[0].imgs;
        console.log(imgs);
        var imgx  = imgs.split('|');

        for (i = 0; i < files; i++) {
            var n = i;
            n = ("00" + n).slice(-2);

            img = 'http://' + ip + '/' + year + '/' + month + '/' + study + '/1/'+imgx[i];
            combo += '<td style="margin-right: 50%;"><img class="img" onclick="this.classList.toggle(\'active\');verif();" src="http://' + ip + '/' + year + '/' + month + '/' + study + '/1/'+imgx[i]+'"  id="'+imgx[i]+'"></td>';
            //abaixo div modal para amplificar a imagem
            //combo += '<div class="modal fade" id="img' + i + '_mod" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content"><div class="modal-header"><h3 class="modal-title" id="exampleModalLabel">'+study+'</h3><button type="button" class="close" data-dismiss="modal" aria-label="Fechar"><span aria-hidden="true">&times;</span></button></div><div class="modal-body" id="modal_body"><img src="http://' + ip + '/' + year + '/' + month + '/' + study + '/1/'+imgx[i]+'"  id="img' + numb + '"></img></div><div class="modal-footer"></div></div></div></div>';

            x++;
            i1 = i-2;;
            i2 = i1+1;
            i3 = i1+2;
            if (x === 3) {
                combo += '</tr>';
                //combo += '</tr><tr><td><div class="toggle-btn active" onclick="this.classList.toggle(\'active\');verif();" id="'+imgx[i1]+'_btn"><div class="inner-circle"></div></div></td><td><div class="toggle-btn active" onclick="this.classList.toggle(\'active\');verif();" id="'+imgx[i2]+'_btn"><div class="inner-circle"></div></div></td><td><div class="toggle-btn active" onclick="this.classList.toggle(\'active\');verif();" id="'+imgx[i3]+'_btn"><div class="inner-circle"></div></div></td></tr>';
                combo += '<tr>';
                
                x = 0;
            }
            
        }
        if (resto > 0) {
            combo += '</tr><tr>';
            i = i-1;
            var imgl = imgx[i];
            for (t = 1; t <= resto; t++) {
                
                
                i++;
                //combo += '<td><div class="toggle-btn active" onclick="this.classList.toggle(\'active\');verif();" id="'+imgl+'_btn"><div class="inner-circle"></div></div></td>';
                
            }
            combo += '</tr>';
        } else {
            combo += '</tr>';
        }
        combo += '</table>';
        $('#combo').append(combo);
        if(tokn.Infos[0].sel == "1"){
            
            read();
        }

    }
}

//função que lê o arquivo json, caso ele exista
function read(){
    jsnn = jsn.Dados[0].imgs;
    for (var j = 0; j <jsnn.length; j++){
        if(jsnn[j].length>0){
            document.getElementById(jsnn[j]).classList.add("active");
            //verif();
        }
          
    }
   
}

function verif(){
    imgss = '';
    var imgx  = imgs.split('|');
    for (var x = 0; x<files; x++){
        var element = document.getElementById(imgx[x]);
        var classs = element.className;
        var posit = classs.indexOf("active");
        if(posit !== -1){
            imgss += imgx[x]+'|';
        }
        /*
        var element = document.getElementById(imgx[x]+"_btn");
        var classs = element.className;
        var posit = classs.indexOf("active");
        var img  = document.getElementById(imgx[x]);
        if(posit === -1){
            img.style.filter = 'opacity(30%)';
            imgss += imgx[x]+'|';

        }else{
            img.style.filter = 'opacity(100%)';
        }*/
    }

}

function action(){
    verif();
    var request = new XMLHttpRequest();
    request.onreadystatechange = function (){
        if (request.readyState === XMLHttpRequest.DONE){
            if (request.status === 200){
                jsonn = JSON.parse(request.response);
                if (jsonn.Dados[0].status == "OK"){
                    console.log("tkn=" + token + "&imgs=" + imgss + "&fls=" + files + "&exm=" + exam + "&dir=" + dir);
                    abreModal();
                }else{
                    document.location.reload();
                }
            }
        }
    };
    request.open('GET', "save.php?tkn=" + token + "&imgs=" + imgss + "&fls=" + files + "&exm=" + exam + "&dir=" + dir);
    request.send();
}

function abreModal() {
    $("#modal").modal({
      show: true
    });
}

function fdp() {
    
        //var pdf = ip+'/'+portal+'/select_img/pdf_imgs.php?tkn='+token;
        // window.location=ender;
        envia = 'envia.php?tkn=' + token + '&dir=' + dir;
        if (typeof token != 'undefined' && typeof dir != 'undefined') {
            console.log('sim');
            window.location = envia;
        } else {
            console.log('nao');
        }
    
    }

