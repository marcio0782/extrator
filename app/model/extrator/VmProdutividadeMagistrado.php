<?php

class VmProdutividadeMagistrado extends TRecord
{
    const TABLENAME  = 'etl.vm_produtividade_magistrado';
    const PRIMARYKEY = 'id'; // ajuste se não houver 'id' ou for outro campo único
    const IDPOLICY   = 'max'; // ou 'serial', conforme o comportamento da view/tabela

    public function __construct($id = NULL, $callObjectLoad = TRUE)
    {
        parent::__construct($id, $callObjectLoad);
        
        parent::addAttribute('nome_magistrado');
        parent::addAttribute('redistribuido');
        parent::addAttribute('numero');
        parent::addAttribute('grau');
        parent::addAttribute('id_tipo_lotacao');
        parent::addAttribute('tipo_lotacao');
        parent::addAttribute('recebe_distribuicao');
        parent::addAttribute('pa_id_lotacao');
        parent::addAttribute('pa_lotacao');
        parent::addAttribute('pa_cod_serventia');
        parent::addAttribute('pa_nome_serventia');
        parent::addAttribute('cod_serventia_de_para');
        parent::addAttribute('nome_serventia_de_para');
        parent::addAttribute('cod_serventia');
        parent::addAttribute('nome_serventia');
        parent::addAttribute('cod_secretaria');
        parent::addAttribute('nome_secretaria');
        parent::addAttribute('db_classeprocessual');
        parent::addAttribute('classe');
        parent::addAttribute('dt_classe_inicio');
        parent::addAttribute('dt_classe_fim');
        parent::addAttribute('idmovimento');
        parent::addAttribute('datahora');
        parent::addAttribute('identificadormovimento');
        parent::addAttribute('tipomovimento');
        parent::addAttribute('codigomovimento');
        parent::addAttribute('descricaomovimento');
        parent::addAttribute('codigopainacional');
        parent::addAttribute('responsavelmovimento');
        parent::addAttribute('tiporesponsavelmovimento');
        parent::addAttribute('tipodecisao');
        parent::addAttribute('magistradoprolator');
        parent::addAttribute('codigomunicipioibge');
        parent::addAttribute('instancia');
        parent::addAttribute('magistrado');
        parent::addAttribute('classe_indicadores');
        parent::addAttribute('ano');
        parent::addAttribute('dt_movimento');
        parent::addAttribute('tipo_ato');
    }
}
