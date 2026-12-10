var url = window.location.href;
var urlx = url.split('tkn=');
var token = urlx[1];
token = token.replace('#', '');
var tokn = '';
var study = '';
var numb = '';
var ip = '';
var portal = '';
var year = '';
var month = '';
var exam = '';
var img = '';
var i = 1;
var files = 0;
var imgs = '';
var jsn = '';
var dir = '';
var c = 0;
var ordem = '';
var sel = 0;
var alll = 0;
var envio = '';
var prefx = 0;
var prfx = '';
var all = '';
var prfx_imgs = '';
var mrct_ord = 0;
var element = '';
var aft_ord = '';
var image_x = '';
var mrrlss = 0;
var total = 0;
var passou = 0;
var secao = 0;
var position = 0;
var imgs_mrct = '';
var imagens = '';
var elemento = '';
var goo = 0;
var divid = 5;
var soma = 0;
var oo = 0;
var standardd = '';
var flg = 0;
var imgs_array = [];
var order_auto = 0;
var manual = 0;
var correto = 0;

window.addEventListener("load", function () {
    $(document).ready(function () {
        carrega();
        manual = 0;
        document.getElementById("all_1").checked = false;
        document.getElementById("all_2").checked = false;

    });
});

$(document).ready(function () {
    $(all_1).click(function () {
        manual = 0;
        document.getElementById('automatica').classList.remove("btn-success");
        document.getElementById('automatica_ii').classList.remove("btn-success");
        document.getElementById('automatica').classList.add("btn-primary");
        document.getElementById('automatica_ii').classList.add("btn-primary");
        document.getElementById('automatica').innerHTML = 'Seleção Automática';
        document.getElementById('automatica_ii').innerHTML = 'Seleção Automática';
        goo = 1;
        document.getElementById('automatica').setAttribute('onclick','render_select()');
        document.getElementById('automatica_ii').setAttribute('onclick','render_select()');
        all_img();
    });
    $(all_2).click(function () {
        document.getElementById('automatica').classList.remove("btn-success");
        document.getElementById('automatica_ii').classList.remove("btn-success");
        document.getElementById('automatica').classList.add("btn-primary");
        document.getElementById('automatica').innerHTML = 'Seleção Automática';
        document.getElementById('automatica_ii').classList.add("btn-primary");
        document.getElementById('automatica_ii').innerHTML = 'Seleção Automática';
        goo = 1;
        document.getElementById('automatica').setAttribute('onclick','render_select()');
        document.getElementById('automatica_ii').setAttribute('onclick','render_select()');
        not_img();
    });

    $("#inicio").click(function () {
        carrega();
        document.getElementById("all_1").checked = false;
        document.getElementById("all_2").checked = false;
        document.getElementById("form_mrct").style.display = 'none';
        document.getElementById("form_mrct_ii").style.display = 'none';

        //document.getElementById("numero_ii").style.visibility = "hidden";
        document.getElementById("acao").style.visibility = "hidden";
        document.getElementById("prev_images").style.visibility = "hidden";
        document.getElementById("next_images").style.visibility = "hidden";
        document.getElementById("inicio").style.visibility = "hidden";
    });
    $("#prev_images").click(function () {
        ant();
        document.getElementById("all_1").checked = false;
        document.getElementById("all_2").checked = false;
    });
    $("#next_images").click(function () {
        prox();
        document.getElementById("all_1").checked = false;
        document.getElementById("all_2").checked = false;
    });
});


function carrega() {
    goo = 0;
    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.readyState === XMLHttpRequest.DONE) {
            if (request.status === 200) {

                tokn = JSON.parse(request.response);
                if (tokn.Infos[0].status == "OK") {

                    if ((tokn.Infos[0].sel == "0")) {
                        console.log('aqui');
                        sel = 0;
                        dir = tokn.Infos[0].dir
                        exam = tokn.Infos[0].exam;

                        if (exam == 'MR' || exam == 'CT') {

                        } else {
                            $("#form_indx").show();
                        }
                        count();
                    } else {
                        sel = 1;
                        dir = tokn.Infos[0].dir;

                        exam = tokn.Infos[0].exam;

                        if (exam == 'MR' || exam == 'CT') {

                        } else {
                            $("#form_indx").show();

                        }

                        open();

                    }

                } else {
                    console.log('erro');
                }
            }
        }
    };
    request.open('GET', "carrega.php?tkn=" + token);
    request.send();
}

function open() {
    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.readyState === XMLHttpRequest.DONE) {
            if (request.status === 200) {

                jsn = JSON.parse(request.response);

                count();
            } else {
                document.location.reload();

            }
        }
    };
    request.open('GET', 'openj.php?tkn=' + token + '&dir=' + dir);
    request.send();
}

function count() {
    var classs = '';
    if (tokn.Infos[0].status == 'NOT') {
        document.location.reload();
    } else {
        var td = "";
        $('#combo').empty();

        combo = '<table class="table table-image"  id="indx"><tr>';
        files = tokn.Infos[0].file;
        var resto = files % 3;
        var x = 0;
        ip = tokn.Infos[0].ip;
        portal = tokn.Infos[0].portal;
        year = tokn.Infos[0].year;
        month = tokn.Infos[0].month;
        exam = tokn.Infos[0].exam;
        study = tokn.Infos[0].study;
        imgs = tokn.Infos[0].imgs;
        imgs_ord = c + '_' + imgs;
        var imgx = imgs.split('|');

        for (i = 0; i < files; i++) {
            var n = i;
            n = ("00" + n).slice(-2);
            clic = 'onclick="this.classList.toggle(\'active\');order(this.id);"';
            img = 'http://' + ip + '/' + year + '/' + month + '/' + study + '/1/' + imgx[i];

            if (exam == 'CR') {
                document.getElementById("acao").style.visibility = "visible";
                combo += '<td style="margin-right: 50%;" class="td"><img class="img_cr" onclick="this.classList.toggle(\'active\');order(this.id);" src="http://' + ip + '/' + year + '/' + month + '/' + study + '/1/' + imgx[i] + '"  id="' + imgx[i] + '"></td>';

            } else if (exam == 'MR' || exam == 'CT') {
                document.getElementById("acao").style.display = "none";
                combo += '<td style="margin-right: 50%;" class="td"><figure class="fig" id="' + imgx[i] + '" onclick="mrct(this.id);after_ord(this.id);"><img class="img_mrct" alt="Avatar" src="http://' + ip + '/' + year + '/' + month + '/' + study + '/1/' + imgx[i] + '"  id="' + imgx[i] + '"><figcaption class="text" id="middle">Abrir imagens</figcaption></figure></td>';
            } else {
                combo += '<td style="margin-right: 50%;" class="td"><img class="img" onclick="this.classList.toggle(\'active\');order(this.id);" src="http://' + ip + '/' + year + '/' + month + '/' + study + '/1/' + imgx[i] + '"  id="' + imgx[i] + '"></td>';
                document.getElementById("acao").style.visibility = "visible";
            }

            /*if(exam == 'MR' || exam == 'CT'){
                combo += '<p id="middle" class="text">Clique para ver todas as imagens</p>';
            }*/

            //abaixo div modal para amplificar a imagem
            //combo += '<div class="modal fade" id="img' + i + '_mod" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true"><div class="modal-dialog" role="document"><div class="modal-content"><div class="modal-header"><h3 class="modal-title" id="exampleModalLabel">'+study+'</h3><button type="button" class="close" data-dismiss="modal" aria-label="Fechar"><span aria-hidden="true">&times;</span></button></div><div class="modal-body" id="modal_body"><img src="http://' + ip + '/' + year + '/' + month + '/' + study + '/1/'+imgx[i]+'"  id="img' + numb + '"></img></div><div class="modal-footer"></div></div></div></div>';

            x++;
            i1 = i - 2;;
            i2 = i1 + 1;
            i3 = i1 + 2;
            if (x === 3) {
                combo += '</tr>';
                //combo += '</tr><tr><td><div class="toggle-btn active" onclick="this.classList.toggle(\'active\');verif();" id="'+imgx[i1]+'_btn"><div class="inner-circle"></div></div></td><td><div class="toggle-btn active" onclick="this.classList.toggle(\'active\');verif();" id="'+imgx[i2]+'_btn"><div class="inner-circle"></div></div></td><td><div class="toggle-btn active" onclick="this.classList.toggle(\'active\');verif();" id="'+imgx[i3]+'_btn"><div class="inner-circle"></div></div></td></tr>';
                combo += '<tr>';

                x = 0;
            }

        }
        if (resto > 0) {
            combo += '</tr><tr>';
            i = i - 1;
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
        if (tokn.Infos[0].sel == "1") {
            read();
        }
        if (exam == 'MR' || exam == 'CT') {
            document.getElementById("automatica").style.visibility = "visible";
            document.getElementById("automatica_ii").style.visibility = "visible";
            document.getElementById("acao").disabled = true;
            after_clicked();
        }

    }
}

//função que lê o arquivo json, caso ele exista
function read() {
    if (exam == 'MR' || exam == 'CT') {
        if (mrct_ord == 1) {

            return;
        } else {
            ordn();

            return;
        }

    }

    jsnn = jsn.Dados[0].imgs;
    for (var j = 0; j < jsnn.length; j++) {
        if (jsnn[j].length > 0) {

            document.getElementById(jsnn[j]).classList.add("active");
        }

    }

    ordn();

}

function order(clicked_id) {
    elem = clicked_id;
    if (elem) {
        document.getElementById('automatica').classList.remove("btn-primary");
        document.getElementById('automatica').classList.add("btn-success");
        document.getElementById('automatica').innerHTML = 'Gerar PDF';
        document.getElementById('automatica_ii').classList.remove("btn-primary");
        document.getElementById('automatica_ii').classList.add("btn-success");
        document.getElementById('automatica_ii').innerHTML = 'Gerar PDF';
        goo = 0;
        document.getElementById('automatica').setAttribute('onclick','action()');
        document.getElementById('automatica_ii').setAttribute('onclick','action()');
        //document.getElementById('automatica').id = 'acao';
    }
    console.log(order_auto)
    if (order_auto === 1) {
        var ordex = ordem.split('|');
        var ordee = '';
        for (i = 0; i < ordex.length; i++) {
            var inic = ordex[i].substr(0, 2);
            if (inic != prfx) {
                ordee += '|' + ordex[i];
            }
        }

        ordem = ordee;
        ordem = ordem.replace('||', "");
        return;
    }
    
    if (alll == 1) {
        var orde = '';

        if (prefx == 2) {
            var imgxx = ordem.split('|');

            for (i = 0; i < imgxx.length; i++) {
                prfxx = imgxx[i].substr(0, 2);
                var posti = imgs_mrct.indexOf(imgxx[i]);

                if (posti == -1) {
                    orde += imgxx[i] + '|';
                }

            }
            if (mrrlss == 1) {
                ordem = ordem + '|' + imgss;

            } else {
                ordem = orde;
            }
            totaliza();

        } else {
            ordem = imgss;
        }

    } else {
        var element = document.getElementById(clicked_id);
        var classs = element.className;
        var posit = classs.indexOf("active");
        if (posit !== -1) {
            if (ordem === '') {
                ordem = clicked_id;
            } else {
                ordem = ordem + "|" + clicked_id;
            }
        } else {
            ordem = ordem.replace('|' + clicked_id, "");
            ordem = ordem.replace(clicked_id + "|", "");
            ordem = ordem.replace(clicked_id, "");
        }
    }

    alll = 0;

    if (prefx !== 2) {
        verif();
    }
    if (exam == 'MR' || exam == 'CT') {
        number_inst();
    }

}

function number_inst() {
    ordx = ordem.split('|');
    var o = 0;
    for (var x = 0; x < ordx.length; x++) {
        if (ordx[x].length > 5 && ordx[x].substr(0, 2) == prfx) {
            o++;
        }
    }
    var subtitulo = '<sub id="subtitl">Limite máximo de 35 imagens.</sub>';
    document.getElementById('numero').innerHTML = o;
    document.getElementById('numero_ii').innerHTML = o;
    var numbers = [3, 6, 8, 9, 12, 15, 16, 20, 24, 25, 30, 35];
    if (numbers.indexOf(o) === -1) {
        document.getElementById('numero').classList.remove('label-info');
        document.getElementById('numero').classList.add('label-danger');
        document.getElementById('numero_ii').classList.remove('label-info');
        document.getElementById('numero_ii').classList.add('label-danger');
        correto = 0;
    } else {
        document.getElementById('numero').classList.remove('label-danger');
        document.getElementById('numero').classList.add('label-info');
        document.getElementById('numero_ii').classList.remove('label-danger');
        document.getElementById('numero_ii').classList.add('label-info');
        correto = 1;
    }
    oo = o;
}

function mrct(clicked_id) {
    goo = 1;
    mrct_ord = 1;
    element = clicked_id;
    elemento = clicked_id;
    document.getElementById("acao").style.visibility = "visible";
    document.getElementById("prev_images").style.visibility = "visible";
    document.getElementById("next_images").style.visibility = "visible";
    document.getElementById("inicio").style.visibility = "visible";

    if ($("#indx").length) {
        document.getElementById("indx").style.display = "none";
    }

    document.getElementById("form_mrct").style.display = "block";
    document.getElementById("form_mrct_ii").style.display = "block";
    envio = clicked_id;
    render_mrct();
}

function render_mrct() {
    prfx = envio.substr(0, 2);
    prefx = 1;
    all = tokn.Infos[0].all;
    console.log(all)
    var imgxx = imgs.split('|');
    var t = 0;
    var last = 0;

    //var rep_prfx = '';
    for (var y = 0; y < imgxx.length; y++) {
        prefxx = imgxx[y].substr(0, 2);
        if (prefxx == prfx) {
            t++;
        }
        console.log(imgxx[y].length);
        if (imgxx[y].length > 5) {
            last++;
        }
    }
    last = last - 1;
    console.log(envio);
    console.log(imgxx[0]);

    if (envio == imgxx[last]) {
        document.getElementById("next_images").disabled = true;
    } else if (envio === imgxx[0]) {
        document.getElementById("prev_images").disabled = true;
    } else {
        document.getElementById("next_images").disabled = false;
        document.getElementById("prev_images").disabled = false;
    }


    prfx_imgs = tokn.Infos[0].all_imgs;
    var td = "";
    var ordx = ordem.split('|');
    $('#combo').empty();

    combo = '<table class="table table-image" id="prefx"><tr>';
    manual = 1;

    var resto = all % 5;
    var x = 0;
    var imgx = prfx_imgs.split('|');
    var r = 0;
    var divsr = 1;
    position = imgx.indexOf(envio);

    var l = 0;
    var ll = 0;

    number_inst();

    for (i = 0; i < all; i++) {

        img = 'http://' + ip + '/' + year + '/' + month + '/' + study + '/1/' + imgx[i];

        prfxx = imgx[i].substr(0, 2);
        var classe = 'img';


        if (ordem.indexOf(imgx[i]) != -1) {
            // console.log(imgx[i]);
            classe = 'img active';
        }
        if (prfxx == prfx) {
            //console.log(t);
            if (t > 1) {
                if (imgx[i] == envio) {
                    ll++;
                }
                if (ll != 0) {
                    combo += '<td style="margin-right: 5%;" class="td"><img class="' + classe + '" onclick="this.classList.toggle(\'active\');order(this.id);" src="http://' + ip + '/' + year + '/' + month + '/' + study + '/1/' + imgx[i] + '"  id="' + imgx[i] + '"></td>';
                    x++;
                    l++;

                }
                if (l > 50) {
                    ll = 0;
                    l = 0;
                }
            } else {
                combo += '<td style="margin-right: 5%;" class="td"><img class="' + classe + '" onclick="this.classList.toggle(\'active\');order(this.id);" src="http://' + ip + '/' + year + '/' + month + '/' + study + '/1/' + imgx[i] + '"  id="' + imgx[i] + '"></td>';
                x++;
            }

        }

        i1 = i - 2;;
        i2 = i1 + 1;
        i3 = i1 + 2;
        if (x === 5) {
            combo += '</tr>';
            //combo += '</tr><tr><td><div class="toggle-btn active" onclick="this.classList.toggle(\'active\');verif();" id="'+imgx[i1]+'_btn"><div class="inner-circle"></div></div></td><td><div class="toggle-btn active" onclick="this.classList.toggle(\'active\');verif();" id="'+imgx[i2]+'_btn"><div class="inner-circle"></div></div></td><td><div class="toggle-btn active" onclick="this.classList.toggle(\'active\');verif();" id="'+imgx[i3]+'_btn"><div class="inner-circle"></div></div></td></tr>';
            combo += '<tr>';

            x = 0;
        }
    }
    if (resto > 0) {
        combo += '</tr><tr>';
        i = i - 1;
        var imgl = imgx[i];
        for (t = 1; t <= resto; t++) {
            i++;

        }
        combo += '</tr>';
    } else {
        combo += '</tr>';
    }
    combo += '</table>';
    $('#combo').append(combo);

}

function controla() {
    var images = imagens.split('|');
    if (images.length > 100) {
        c = 1;
    }
    else {
        if(images.length < 3){
            modal_erro()
        }
        c = 0;
    }

}


function verif() {
    var j = 0;
    var k = 0;
    imgss = '';

    if (prefx == 1) {
        imgss = ordem;
    } else if (prefx == 0) {
        var imgx = imgs.split('|');
        for (var x = 0; x < files; x++) {
            prfxx = imgx[x].substr(0, 2);
            element = document.getElementById(imgx[x]);
            var classs = element.className;
            var posit = classs.indexOf("active");
            if (posit !== -1) {
                imgss += imgx[x] + '|';
                k++;
            } else {
                j++;
            }
        }
    } else if (prefx == 2) {
        var img_x = imgs_mrct.split('|');
        f = 0;
        for (var x = 0; x < img_x.length; x++) {
            imagem = img_x[x];
            prfxx = img_x[x].substr(0, 2);
            if (prfxx == prfx && imagem.length !== 0) {

                element = document.getElementById(img_x[x]);
                var classs = element.className;

                var posit = classs.indexOf("active");
                var positt = ordem.indexOf(img_x[x]);
                if (posit !== -1 && positt == -1) {

                    imgss += img_x[x] + '|';
                    k++;
                    //console.log(imgss);
                } else if (posit == -1) {

                    imgss = imgss.replaceAll('|' + img_x[x], '');
                    imgss = imgss.replaceAll(img_x[x] + '|', '');
                    imgss = imgss.replaceAll(img_x[x], '');
                }
                f++;

            }
        }

    }

    if (alll == 1) {
        order();
    }

}

function totaliza() {
    ordem = ordem.replaceAll('[object Object]', '');

    while (ordem.charAt(0) === '|') {
        ordem = ordem.substr(1);
    }


    while (ordem.indexOf("|||") !== -1) {
        ordem = ordem.replaceAll('|||', '|');
    }
    while (ordem.indexOf("||") !== -1) {
        ordem = ordem.replaceAll('||', '|');
    }
}

function ordn() {
    verif();
    ord = jsn.Dados[0].ordem;
    /*var ordm = ord.toString();
    ordem = ordm.replaceAll(',', '|');*/
}

function make_array() {
    imgs_array = [];
    var g = 0;
    imgs_mrct = '';
    img_x = prfx_imgs.split('|');
    for (var j = position; j < all; j++) {
        prfxx = img_x[j].substr(0, 2);

        if (prfxx == prfx) {
            imgs_mrct += img_x[j] + '|';
            imgs_array.push(img_x[j]);
        }

        g++;
    }

}

function all_img() {
    mrrlss = 1;
    var tamanho = 0;
    console.log(oo);
    if (exam == 'MR' || exam == 'CT') {
        make_array();
        prefx = 2;
        image_x = imgs_mrct.split('|');
        tamanho = image_x.length;

    } else {
        image_x = imgs.split('|');
        tamanho = files;
    }

    var j = 0;
    var g = 0;
    if (prefx == 2) {
        /*if (tamanho >= 35) {
            document.getElementById("subtitl").style.visibility = "visible";
        }else{
            document.getElementById("subtitl").style.visibility = "hidden";
        }*/
    }

    for (var j = 0; j < tamanho; j++) {
        var id = image_x[j];
        var img = document.getElementById(id);
        if (prefx == 2) {
            if (id.length !== 0) {
                var classs = img.className;
                var posit = classs.indexOf("active");
                if (posit == -1) {
                    img.classList.toggle('active');
                }
            }

        } else {
            var classs = img.className;
            var posit = classs.indexOf("active");
            if (posit == -1) {
                img.classList.toggle('active');
            }
        }

    }
    alll = 1;
    verif();
}

function not_img() {
    mrrlss = 0;
    //console.log(ordem);
    var tamanho = 0;
    if (exam == 'MR' || exam == 'CT') {
        prefx = 2;
        imgs_mrct = '';
        make_array();

        imgs_mrct = imgs_mrct.substr(0, imgs_mrct.length - 1);

        image_x = imgs_mrct.split('|');
        tamanho = image_x.length;
    } else {
        image_x = imgs.split('|');
        tamanho = files;
    }
    for (var j = 0; j < tamanho; j++) {
        var id = image_x[j];
        var img = document.getElementById(id);
        if (prefx == 2) {
            if (id.length !== 0) {
                var classs = img.className;
                var posit = classs.indexOf("active");
                if (posit !== -1) {
                    img.classList.toggle('active');
                }
            }
        } else {
            var classs = img.className;
            var posit = classs.indexOf("active");
            if (posit !== -1) {
                img.classList.toggle('active');
            }
        }

    }
    alll = 1;
    verif();
}

function action() {
    if(exam == 'MR' || exam == 'CT'){
        if(correto === 0 && goo == 0){
            modal_errro();
            return;
        } else {
            totaliza();
        }

    }
    var ord = '';

    if (prefx == 2) {
        imgss = ordem;
        imagens = imgss;
    } else {
        ord = ordem;
        imagens = ord;
    }
    //controla();
    data = new FormData();
    data.set('tkn', token);
    data.set('imgs', imgss);
    data.set('fls', files);
    data.set('exm', exam);
    data.set('dir', dir);
    data.set('ord', ord);
    data.set('prfx', prfx);
    var request = new XMLHttpRequest();
    request.onreadystatechange = function () {
        if (request.readyState === XMLHttpRequest.DONE) {
            if (request.status === 200) {
                jsonn = JSON.parse(request.response);
                if (jsonn.Dados[0].status == "OK") {
                    if (ordem == '') {
                        ordem = imgss;
                    }
                    flag_update();
                    /*if(goo === 0){
                        abreModal();
                    }else{
                        fdp();
                    }*/

                } else {
                    document.location.reload();
                }
            }

        }
    };
    request.open('POST', "save.php", true);
    request.send(data);
}

function prox() {
    var imgx = imgs.split('|');
    position = imgx.indexOf(elemento);
    postion = position + 1;
    var prox_img = imgx[postion];
    mrct(prox_img);

}
function ant() {
    var imgx = imgs.split('|');
    position = imgx.indexOf(elemento);
    postion = position - 1;
    var ant_img = imgx[postion];
    mrct(ant_img);
}

function abreModal() {
    $("#modal").modal({
        show: true
    });
}

function modal_erro() {
    $("#modal_erro").modal({
        show: true
    });
    $("#modal_erro").on("hidden.bs.modal", function () {
        location.reload();
    });
}

function modal_errro() {
    $("#modal_errro").modal({
        show: true
    });
}

function redireciona() {
    if (goo == 1) {
        standardd = document.getElementById("select_padrao").value;
        gooo();

    } else {
        fdp();
    }
}

function fdp() {
    envia = 'envia.php?tkn=' + token + '&dir=' + dir;
    if ((exam == 'MR' || exam == 'CT')) {
        if (flg == 1) {
            standardd = document.getElementById("select_padrao").value;
        }
        envia += '==&padrao=' + standardd + '&prfx=' + prfx;
    }

    if (typeof token != 'undefined' && typeof dir != 'undefined') {
        window.location = envia;
    } else {
        alert('Erro ao exibir imagens!');
    }

}

function after_ord(clicked_id) {
    var posit = aft_ord.indexOf(clicked_id);
    if (posit == -1) {
        if (aft_ord === '') {
            aft_ord = clicked_id;
        } else {
            aft_ord = aft_ord + "|" + clicked_id;
        }
    }
}

function after_clicked() {
    if (aft_ord !== '') {
        var aftrx = aft_ord.split('|');
        for (var f = 0; f <= aftrx.length; f++) {
            if (typeof aftrx[f] != 'undefined') {
                //console.log(aftrx[f]);
                document.getElementById(aftrx[f]).style.filter = "opacity(70%)";
            }

        }
    }
}

function gooo() {
    order_auto = 1;
    order();
    var numeros = [6, 8, 3, 6, 9, 12, 15, 12, 16, 20, 24, 15, 20, 25, 30, 35];
    var formatos = ['2x3', '2x4', '3x1', '3x2', '3x3', '3x4', '3x5', '4x3', '4x4', '4x5', '4x6', '5x3', '5x4', '5x5', '5x6', '5x7'];
    posicao = formatos.indexOf(standardd);
    var divide = numeros[posicao];
    prefx = 2;
    goo = 1;
    serie = imgs_array.length;
    tudo = tokn.Infos[0].all;
    seq = serie / divide;
    seq = Math.trunc(seq);
    var r = 0;
    var x = 0;
    var ordg = '';
    //var tudog = tokn.Infos[0].all_imgs;
    //var tudox = tudog.split('|');

    for (var t = 0; t < imgs_array.length; t++) {
        r++;

        if (r === seq) {
            x++;
            if (x > divide) {
                break;
            }
            ordg += imgs_array[t] + '|';
            r = 0;

        }
    }
    ordem = ordem + ordg;
    action();
}

function flag_update() {
    var request = new XMLHttpRequest();

    request.onreadystatechange = function () {
        if (request.readyState === XMLHttpRequest.DONE) {
            if (request.status === 200) {
                jsonn = JSON.parse(request.response);

                if (jsonn.Resposta[0].status == "OK") {
                    if (goo === 0) {
                        if (exam == 'MR' || exam == 'CT') {
                            render_select();
                        } else {
                            abreModal();
                        }
                    } else {
                        fdp();
                    }

                } else {
                    document.location.reload();
                }
            }

        }
    };
    request.open('GET', "update.php?tkn=" + token);
    request.send();
}

function modal_select() {

    $("#modal_mrct").modal({
        show: true
    });
}

function render_select() {
    make_array();

    console.log(imgs_array.length);
    var numeros = [6, 8, 3, 6, 9, 12, 15, 12, 16, 20, 24, 15, 20, 25, 30, 35];
    var formatos = ['2x3', '2x4', '3x1', '3x2', '3x3', '3x4', '3x5', '4x3', '4x4', '4x5', '4x6', '5x3', '5x4', '5x5', '5x6', '5x7'];
    var displa = [];
    var b = 0;
    if (goo == 1) {
        if (imgs_array.length >= 35) {
            displa = formatos;
        } else if (imgs_array.length < 3) {
            modal_erro();
            return;
        } else {
            for (var n = 0; n < numeros.length; n++) {
                if (numeros[n] <= imgs_array.length) {
                    console.log(numeros[n]);
                    displa.push(formatos[n]);
                }
            }
        }
    } else {
        for (var n = 0; n < numeros.length; n++) {
            if (numeros[n] == oo) {
                b++;
                displa.push(formatos[n]);
            }
        }
    }


    if (b > 1 || goo == 1) {
        flg = 1;
        $('#combo_modal').empty();
        var combo_modal = '';
        combo_modal += '<select class="form-select" id="select_padrao">';
        for (var z = 0; z < displa.length; z++) {
            var optionn = displa[z].replace("x", ",");
            combo_modal += '<option value="' + displa[z] + '">' + optionn + '</option>';
        }
        combo_modal += '</select>';
        $('#combo_modal').append(combo_modal);
        modal_select();

    } else {
        flg = 2;
        b = 0;
        standardd = displa[0];
        abreModal();
    }


}



