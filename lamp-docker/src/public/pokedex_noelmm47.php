<?php
$pokemon = [
['id' => 1, 'nombre' => 'Bulbasaur', 'tipo1' => 'Planta', 'tipo2' => 'Veneno'],
['id' => 4, 'nombre' => 'Charmander', 'tipo1' => 'Fuego'],
['id' => 6, 'nombre' => 'Charizard', 'tipo1' => 'Fuego', 'tipo2' => 'Volador'],
['id' => 11, 'nombre' => 'Metapod', 'tipo1' => 'Bicho'],
['id' => 12, 'nombre' => 'Butterfree', 'tipo1' => 'Bicho', 'tipo2' => 'Volador'],
['id' => 13, 'nombre' => 'Weedle', 'tipo1' => 'Bicho', 'tipo2' => 'Veneno'],
['id' => 16, 'nombre' => 'Pidgey', 'tipo1' => 'Normal', 'tipo2' => 'Volador'],
['id' => 19, 'nombre' => 'Rattata', 'tipo1' => 'Normal'],
['id' => 21, 'nombre' => 'Spearow', 'tipo1' => 'Normal', 'tipo2' => 'Volador'],
['id' => 23, 'nombre' => 'Ekans', 'tipo1' => 'Veneno'],

];

public function filtro_tipo(array $pokemon, string $tipo): array
{
    array $ret= [];
    foreach($pokemon as $poke){
        echo 'POKEMON ACTUAL';
        print_r($poke);
        echo '<br>';
        if($poke['tipo1'] === $tipo || ($poke['tipo2'] && $poke['tipo2'] === $tipo)){
            //Si coincide el tipo 1, ó existe tipo2 y coincide el tipo2
            $ret = $poke;
            echo 'POKEMON FILTRADO';
            print_r($ret);
            echo '<br><br>';
        }
    }

    return $ret;
}

public function pintar_tabla(array $pokemon): string
{
    //Inicio de la tabla y creación de la cabecera con sus columnas
    string tabla= "<table><th><tc>ID</tc><tc>Pokemon</tc><tc>Tipo</tc></th>";

    //Por cada pokemon en el array, se escribe una fila rellenando cada columna
    foreach($pokemon as $poke){
        tabla+= "<tr><tc>" . $poke['id'] . "</tc><tc>" . $poke['nombre'] . "</tc><tc>" . $poke['tipo1'];
        //Si el pokemon tiene un segundo tipo, se añade /tipo2 a la columna del Tipo
        if($poke['tipo2'])
            tabla+= "/" . $poke['tipo2'];
        tabla+= '</tc></tr>';
    }
    
    //Tras terminar todas las filas, se cierra la tabla
    tabla+="</table>";

    return tabla;
}
?>