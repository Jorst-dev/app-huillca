$(function () {
   
    $(".reg_producto .btn_mostrar").click(function(e){
        e.preventDefault();
        let cod_prod = $(this).closest(".reg_producto").find(".cod_prod").text();
        console.log("Código producto:", cod_prod);
        location.href = "mostrar.php?cod_prod=" + cod_prod;
    });
    
    
    $(".reg_cliente .btn_mostrar").click(function(e){
        e.preventDefault();
        let cod_cli = $(this).closest(".reg_cliente").find(".cod_cli").text();
        console.log("Código cliente:", cod_cli);
        location.href = "mostrar.php?cod_cli=" + cod_cli;
    });
});