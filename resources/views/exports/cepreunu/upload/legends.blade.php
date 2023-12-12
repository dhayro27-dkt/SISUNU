<table>
    <thead>
        <tr>
            <th>NRO</th>
            <th>NOMBRE DE CAMPO</th>
            <th>DESCRIPCIÓN</th>
            <th>NOTAS</th>
        </tr>
    </thead>
	<tbody>
		<tr>
            <th>1</th>
			<th>CODIGO_TIPO_DOCUMENTO</th>
            <th>Indicar el código del tipo de documento</th>
            <th>- Es obligatorio, los datos están en la hoja MAESTRO GENERAL</th>
        </tr>
		<tr>
            <th>2</th>
			<th>NUMERO_DOCUMENTO</th>
            <th>Indicar el número de documento</th>
            <th>- Es obligatorio</th>
        </tr>
		<tr>
            <th>3</th>
			<th>CODIGO_SOLO_UN_APELLIDO</th>
            <th>Indicar si el postulante solo tiene un solo apellido</th>
            <th>- Es obligatorio, 1 => si tiene sólo un apellido y 0 => si tiene ambos apellidos</th>
        </tr>
		<tr>
            <th>4</th>
			<th>PRIMER_APELLIDO</th>
            <th>Indicar el primer apellido del postulante</th>
            <th>- Es obligatorio</th>
        </tr>
		<tr>
            <th>5</th>
			<th>SEGUNDO_APELLIDO</th>
            <th>Indicar el segundo apellido del postulante</th>
            <th>- Es obligatorio</th>
        </tr>
		<tr>
            <th>6</th>
			<th>NOMBRES</th>
            <th>Indicar los nombres del postulante</th>
            <th>- Es obligatorio</th>
        </tr>
		<tr>
            <th>7</th>
			<th>ESTADO_CIVIL</th>
            <th>Indicar el estado civil del postulante</th>
            <th>- Es obligatorio, los datos están en la hoja MAESTRO GENERAL</th>
        </tr>
        <tr>
            <th>8</th>
			<th>APELLIDO_CASADA</th>
            <th>Indicar el apellido de casada</th>
            <th>- Es opcional</th>
        </tr>
		<tr>
            <th>9</th>
			<th>SEXO</th>
            <th>Indicar el código asignado al sexo del postulante</th>
            <th>- Es obligatorio, los datos están en la hoja MAESTRO GENERAL</th>
        </tr>
		<tr>
            <th>10</th>
			<th>CODIGO_NACIMIENTO_PAIS</th>
            <th>Indicar el código asignado al pais de nacimiento del postulante</th>
            <th>- Es obligatorio, los datos están en la hoja PAISES</th>
        </tr>
		<tr>
            <th>11</th>
			<th>CODIGO_NACIONALIDAD</th>
            <th>Indicar el código asignado a la nacionalidad del postulante</th>
            <th>- Es obligatorio, los datos están en la hoja NACIONALIDADES</th>
        </tr>
		<tr>
            <th>12</th>
			<th>CODIGO_NACIMIENTO_UBIGEO</th>
            <th>Indicar el código asignado al ubigeo de nacimiento del postulante</th>
            <th>- Es obligatorio, los datos están en la hoja UBIGEO</th>
        </tr>
		<tr>
            <th>13</th>
			<th>FECHA_NACIMIENTO</th>
            <th>Indicar la fecha de nacimiento del postulante</th>
            <th>- Es obligatorio (Formato: DD/MM/YYYY)</th>
        </tr>
		<tr>
            <th>14</th>
			<th>CONDICION_DISCAPACIDAD</th>
            <th>Indicar el código asignado a la condición de discapacidad del postulante</th>
            <th>- Es obligatorio, los datos están en la hoja MAESTRO GENERAL</th>
        </tr>
		<tr>
            <th>15</th>
			<th>TIPO DE DISCAPACIDAD</th>
            <th>Indicar el código asignado al tipo de discapacidad del postulante</th>
            <th>- Es obligatorio, en caso la condición de discapacidad sea SI, Los datos están en la hoja MAESTRO GENERAL</th>
        </tr>
		<tr>
            <th>16</th>
			<th>CELULAR</th>
            <th>Indicar el número de celular del postulante.</th>
            <th>- Es obligatorio</th>
        </tr>
		<tr>
            <th>17</th>
			<th>TELEFONO</th>
            <th>Indicar el número de telefono del postulante.</th>
            <th>- Es opcional</th>
        </tr>
		<tr>
            <th>18</th>
			<th>CORREO_ELECTRONICO</th>
            <th>Indicar el correo electrónico del postulante.</th>
            <th>- Es obligatorio</th>
        </tr>
		<tr>
            <th>19</th>
			<th>CODIGO_UBIGEO_DIRECCION</th>
            <th>Indicar el código de ubigeo de la dirección actual del postulante</th>
            <th>- Es obligatorio, los datos están en la hoja UBIGEO</th>
        </tr>
		<tr>
            <th>20</th>
			<th>DIRECCION</th>
            <th>Indicar la dirección actual del postulante</th>
            <th>- Es obligatorio</th>
        </tr>
		<tr>
            <th>21</th>
			<th>GRADUACION</th>
            <th>Indicar el año de graduación que terminará o terminó la secundaria</th>
            <th>- Es obligatorio</th>
        </tr>
		<tr>
            <th>22</th>
			<th>CODIGO_PAIS_COLEGIO</th>
            <th>Indicar el código del país del colegio del postulante</th>
            <th>- Es obligatorio, los datos están en la hoja PAISES</th>
        </tr>
		<tr>
            <th>23</th>
			<th>CODIGO_COLEGIO</th>
            <th>Indicar el código del colegio del postulante</th>
            <th>- Es obligatorio si el país del colegio del postulante es PERÚ. Los datos están en la hoja COLEGIOS</th>
        </tr>
		<tr>
            <th>24</th>
			<th>NOMBRE_COLEGIO</th>
            <th>Indicar el nombre del colegio</th>
            <th>- Es obligatorio si el país del colegio del postulante es diferente a PERÚ.</th>
        </tr>
        <tr>
            <th>25</th>
			<th>TIPO_COLEGIO</th>
            <th>Indicar el tipo del colegio</th>
            <th>- Es obligatorio si el país del colegio del postulante es diferente a PERÚ. Los datos están en la hoja de MAESTRO GENERAL</th>
        </tr>
		<tr>
            <th>26</th>
			<th>VECES_POST_UNU</th>
            <th>Indicar las veces que postuló a la UNU el postulante</th>
            <th>- Es obligatorio, tipo de dato entero.</th>
        </tr>
		<tr>
            <th>27</th>
			<th>VECES_POST_OTROS</th>
            <th>Indicar las veces que postuló a otras universidades el postulante</th>
            <th>- Es obligatorio, tipo de dato entero.</th>
        </tr>
		<tr>
            <th>28</th>
			<th>LENGUA_MATERNA</th>
            <th>Indicar la lengua materna del postulante</th>
            <th>- Es obligatorio</th>
        </tr>
		<tr>
            <th>29</th>
			<th>IDENTIDAD_ETNICA</th>
            <th>Indicar la identidad étnica del postulante</th>
            <th>- Es opcional</th>
        </tr>
		<tr>
            <th>30</th>
			<th>CODIGO_LENGUA_NATIVA</th>
            <th>Indicar el código de la lengua nativa del postulante</th>
            <th>- Es opcional, los datos se encuentran en la hoja LENGUA NATIVA</th>
        </tr>
		<tr>
            <th>31</th>
			<th>CODIGO_LENGUA_EXTRANJERA</th>
            <th>Indicar el código de la lengua nativa del postulante</th>
            <th>- Es opcional, los datos se encuentran en la hoja LENGUA EXTRANJERA</th>
        </tr>
		<tr>
            <th>32</th>
			<th>CODIGO_LUGAR_INSCRIPCION</th>
            <th>Indicar el código del lugar de inscripción del postulante</th>
            <th>- Es obligatorio, los datos se encuentran en la hoja CARRERAS PROFESIONALES</th>
        </tr>
		<tr>
            <th>33</th>
			<th>CODIGO_CARRERA</th>
            <th>Indicar el código de la carrera profesional del postulante</th>
            <th>- Es obligatorio, los datos se encuentran en la hoja CARRERAS PROFESIONALES</th>
        </tr>
		<tr>
            <th>34</th>
			<th>OBSERVACION</th>
            <th>Indicar si el postulante tiene alguna observación en su inscripción</th>
            <th>- Es opcional</th>
        </tr>
	</tbody>
</table>
