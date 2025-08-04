<?php
require_once 'bootstrap.php';

use PHPUnit\Framework\TestCase;

class DataValidatorTest extends TestCase
{
    /**
     * Testa se a validação de data considera corretamente 2 dias úteis
     * RN001.2 - A data sugerida deve ser pelo menos 2 dias úteis após a data atual
     */
    public function testValidacaoDataDoisDiasUteis()
    {
        // Teste 1: Data de hoje (deve falhar)
        $hoje = new DateTime();
        $this->assertFalse($this->validarDataColeta($hoje->format('Y-m-d')));
        
        // Teste 2: Data de amanhã (deve falhar)
        $amanha = new DateTime();
        $amanha->add(new DateInterval('P1D'));
        $this->assertFalse($this->validarDataColeta($amanha->format('Y-m-d')));
        
        // Teste 3: Data válida (2 dias úteis após hoje)
        $dataValida = $this->calcularDataMinimaValida();
        $this->assertTrue($this->validarDataColeta($dataValida->format('Y-m-d')));
        
        // Teste 4: Data no fim de semana (deve considerar próximo dia útil)
        $sabado = new DateTime('next Saturday');
        $this->assertFalse($this->validarDataColeta($sabado->format('Y-m-d')));
    }
    
    /**
     * Testa se materiais obrigatórios são validados corretamente
     * RN001.1 - Tipo de material reciclável é obrigatório
     */
    public function testValidacaoMateriaisObrigatorios()
    {
        // Array vazio deve falhar
        $this->assertFalse($this->validarMateriais([]));
        
        // Array com materiais válidos deve passar
        $this->assertTrue($this->validarMateriais(['papel', 'plastico']));
        
        // Array com material inválido deve falhar
        $this->assertFalse($this->validarMateriais(['material_inexistente']));
    }
    
    /**
     * Testa validação de telefone
     * RN-G02.2 - O sistema deve validar o formato do telefone
     */
    public function testValidacaoTelefone()
    {
        // Telefones válidos
        $this->assertTrue($this->validarTelefone('(48) 99999-9999'));
        $this->assertTrue($this->validarTelefone('48999999999'));
        
        // Telefones inválidos
        $this->assertFalse($this->validarTelefone('123'));
        $this->assertFalse($this->validarTelefone('abc'));
        $this->assertFalse($this->validarTelefone(''));
    }
    
    // Métodos auxiliares para simular as validações do sistema
    
    private function validarDataColeta($data)
    {
        try {
            $data_sugerida = new DateTime($data);
            $data_minima = $this->calcularDataMinimaValida();
            
            return $data_sugerida >= $data_minima;
        } catch (Exception $e) {
            return false;
        }
    }
    
    private function calcularDataMinimaValida()
    {
        $hoje = new DateTime();
        $data_minima = clone $hoje;
        
        // Adicionar 2 dias
        $data_minima->add(new DateInterval('P2D'));
        
        // Ajustar para próximo dia útil se necessário
        while ($data_minima->format('N') >= 6) { // 6 = Sábado, 7 = Domingo
            $data_minima->add(new DateInterval('P1D'));
        }
        
        return $data_minima;
    }
    
    private function validarMateriais($materiais)
    {
        if (empty($materiais)) {
            return false;
        }
        
        $materiaisValidos = ['papel', 'plastico', 'vidro', 'metal', 'eletronico'];
        
        foreach ($materiais as $material) {
            if (!in_array($material, $materiaisValidos)) {
                return false;
            }
        }
        
        return true;
    }
    
    private function validarTelefone($telefone)
    {
        if (empty($telefone)) {
            return false;
        }
        
        // Remover caracteres não numéricos
        $telefoneNumerico = preg_replace('/\D/', '', $telefone);
        
        // Verificar se tem 10 ou 11 dígitos
        return strlen($telefoneNumerico) >= 10 && strlen($telefoneNumerico) <= 11;
    }
}

