$(function () {
    $(".reg_producto .btn_mostrar").click(function(e){
        let cod_prod = $(this).closest(".reg_producto").children(".cod_prod").text();

        location.href = "mostrar.php?cod_prod=" + cod_prod;
    });
}); 

$(function () {
    $(".reg_cliente .btn_mostrar").click(function(e){
        let cod_cli = $(this).closest(".reg_cliente").children(".cod_cli").text();

        location.href = "mostrar.php?cod_cli=" + cod_cli;
    });
}); 