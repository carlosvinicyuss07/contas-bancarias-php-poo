<?php

class ContaBanco {
    public $numConta;
    protected $tipoConta;
    private $dono;
    private $saldo;
    private $status;

    public function __construct() {
        $this->setSaldo(0);
        $this->setStatus(false);
        echo "<p>Conta criada com sucesso!</p>";
    }


    public function abrirConta($tipoConta) {
        $this->setTipoConta($tipoConta);
        $this->setStatus(true);
        if ($tipoConta == "CC") {
            $this->setSaldo(50);
        } elseif ($tipoConta == "CP") {
            $this->setSaldo(150);
        }
    }

    public function fecharConta() {
        if ($this->getSaldo() > 0) {
            echo "<p>Conta com dinheiro, não posso fechá-la</p>";
        } elseif ($this->getSaldo() < 0) {
            echo "<p>Conta em débito, impossível encerrar</p>";
        } else {
            $this->setStatus(false);
            echo "<p>Conta de {$this->getDono()} fechada com sucesso</p>";
        }
    }

    public function depositar($valor) {
        if ($this->getStatus()) {
            $this->setSaldo($this->getSaldo() + $valor);
            echo "<p>Depósito de R$ {$valor} na conta de {$this->getDono()} </p>";
        } else {
            echo "<p>Impossível depositar, essa conta está fechada</p>";
        }
    }

    public function sacar($valor) {
        if ($this->getStatus()) {
            if ($this->getSaldo() >= $valor) {
                $this->setSaldo($this->getSaldo() - $valor);
                echo "<p>Saque de R$ {$valor} autorizado na conta de {$this->getDono()} </p>";
            } else {
                echo "<p>Saldo insuficiente para saque</p>";
            }
        } else {
            echo "<p>Impossível sacar, essa conta está fechada</p>";
        }
    }

    public function pagarMensalidade() {
        if ($this->getTipoConta() == "CC") {
            $valor = 12;
        } elseif ($this->getTipoConta() == "CP") {
            $valor = 20;
        }

        if ($this->getStatus()) {
            if ($this->getSaldo() >= $valor) {
                $this->setSaldo($this->getSaldo() - $valor);
                echo "<p>Mensalidade de R$ {$valor} debitado na conta de {$this->getDono()} </p>";
            } else {
                echo "<p>Saldo insuficiente</p>";
            }
        } else {
            echo "<p>Impossível pagar, pois a conta está fechada</p>";
        }
    }

    /**
     * @return mixed
     */
    public function getNumConta()
    {
        return $this->numConta;
    }

    /**
     * @param mixed $numConta
     */
    public function setNumConta($numConta)
    {
        $this->numConta = $numConta;
    }

    /**
     * @return mixed
     */
    public function getTipoConta()
    {
        return $this->tipoConta;
    }

    /**
     * @param mixed $tipoConta
     */
    public function setTipoConta($tipoConta)
    {
        $this->tipoConta = $tipoConta;
    }

    /**
     * @return mixed
     */
    public function getDono()
    {
        return $this->dono;
    }

    /**
     * @param mixed $dono
     */
    public function setDono($dono)
    {
        $this->dono = $dono;
    }

    /**
     * @return mixed
     */
    public function getSaldo()
    {
        return $this->saldo;
    }

    /**
     * @param mixed $saldo
     */
    public function setSaldo($saldo)
    {
        $this->saldo = $saldo;
    }

    /**
     * @return mixed
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * @param mixed $status
     */
    public function setStatus($status)
    {
        $this->status = $status;
    }

}