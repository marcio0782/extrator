<?php

use Adianti\Widget\Form\TCombo;
use Adianti\Widget\Form\TEntry;
use Adianti\Widget\Form\TMultiCombo;
use Adianti\Widget\Wrapper\TDBCombo;

class ExtratorDados extends TPage
{
    private $form, $datagrid, $pageNavigation;

    use Adianti\Base\AdiantiStandardListTrait;

    function __construct()
    {
        parent::__construct();


        $this->setDatabase('extrator'); // defines the database
        $this->setActiveRecord('VmProdutividadeMagistrado'); // defines the active record
        $this->setDefaultOrder('id', 'asc');  // defines the default order
        $this->addFilterField('tipo_ato', 'IN', 'tipo_ato'); // add a filter field
        $this->addFilterField('nome_magistrado', 'ILIKE', 'nome_magistrado'); // add a filter field        
        $this->addFilterField('dt_movimento', '>=', 'data_inicio');
        $this->addFilterField('dt_movimento', '<=', 'data_fim');         // add a filter field
        // $this->addFilterField('address', 'like', 'address'); // add a filter field
        // $this->addFilterField('gender', '=', 'gender'); // add a filter field
        // $this->addFilterField('(SELECT name from city WHERE id=customer.city_id)', 'like', 'city_name'); // add a filter field
        // $this->setOrderCommand('city->name', '(select name from city where city_id = id)');

        $this->form = new BootstrapFormBuilder('form_extrator_dados');
        $this->form->setFormTitle('Extrator de Dados');
        $this->form->generateAria();
        $this->form->setFieldSizes('100%');

        $tipo = new TMultiCombo('tipo_ato');
        $tipo->addItems([
            'Sentença' => 'Sentença',
            'Decisão' => 'Decisão',
            'Despacho' => 'Despacho'
            
        ]);

        $data_inicio = new TDate('data_inicio');
        $data_inicio->setMask('dd/mm/yyyy');
        $data_inicio->setDatabaseMask('yyyy-mm-dd');

        $data_fim = new TDate('data_fim');
        $data_fim->setMask('dd/mm/yyyy');
        $data_fim->setDatabaseMask('yyyy-mm-dd');

        $magistrado = new TEntry('nome_magistrado');
        $magistrado->forceUpperCase();

        $this->form->addFields(
            [new TLabel('Tipo'), $tipo],
            [new TLabel('Data Início'), $data_inicio],
            [new TLabel('Data Fim'), $data_fim]
        )->layout = ['col-sm-4', 'col-sm-4', 'col-sm-4'];

        $this->form->addFields([new TLabel('Magistrado'), $magistrado])->layout = ['col-sm-12'];

        $this->form->addAction('Pesquisar', new TAction([$this, 'onSearch']), 'fa:check-circle');

        $this->datagrid = new BootstrapDatagridWrapper(new TDataGrid);
        $this->datagrid->width = '100%';

        $this->datagrid->addColumn(new TDataGridColumn('id', 'Id', 'center', '10%'));
        $this->datagrid->addColumn(new TDataGridColumn('nome_magistrado', 'Nome', 'center', '30%'));
        $this->datagrid->addColumn(new TDataGridColumn('pa_nome_serventia', 'Nome Serventia', 'left', '20%'));
        $this->datagrid->addColumn(new TDataGridColumn('tipo_ato', 'Tipo Ato', 'left', '20%'));
        $this->datagrid->addColumn(new TDataGridColumn('numero', 'Número', 'left', '20%'));
        $this->datagrid->addColumn(new TDataGridColumn('dt_movimento', 'Data Movimento', 'left', '20%'));
        $this->datagrid->addColumn(new TDataGridColumn('datahora', 'Data Hora', 'left', '20%'));
        // $subtotal    = new TDataGridColumn('= count()', 'Subtotal', 'right');
        // $this->datagrid->addColumn($subtotal);
   
        $this->datagrid->createModel();

        $this->pageNavigation = new TPageNavigation;
        $this->pageNavigation->setAction(new TAction([$this, 'onReload']));
        $panel = new TPanelGroup('');
        $panel->add($this->form);
        $panel->add($this->datagrid);
        $panel->addFooter($this->pageNavigation);
       

          // header actions
          $dropdown = new TDropDown('Export', 'fa:download');
          $dropdown->setButtonClass('btn btn-default waves-effect dropdown-toggle');
          $dropdown->addAction( 'Save as CSV', new TAction([$this, 'onExportCSV'], ['register_state' => 'false', 'static'=>'1']), 'fa:table fa-fw blue' );
          $dropdown->addAction( 'Save as XLS', new TAction([$this, 'onExportXLS'], ['register_state' => 'false', 'static'=>'1']), 'fa:file-excel fa-fw purple' );
          $dropdown->addAction( 'Save as PDF', new TAction([$this, 'onExportPDF'], ['register_state' => 'false', 'static'=>'1']), 'far:file-pdf fa-fw red' );
          $dropdown->addAction( 'Save as XML', new TAction([$this, 'onExportXML'], ['register_state' => 'false', 'static'=>'1']), 'fa:code fa-fw green' );
          $panel->addHeaderWidget( $dropdown );

          
        $vbox = new TVBox;
        $vbox->style = 'width: 100%';       
        $vbox->add($panel);

        parent::add($vbox);
    }
       
   
  
}
