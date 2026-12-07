package sistemabancariofx.modelo;

import java.math.BigDecimal;
import java.time.LocalDateTime;
import java.util.ArrayList;
import java.util.Collections;
import java.util.List;

/**
 * Classe abstrata base para contas bancárias, encapsulando saldo, operações e histórico.
 */
public abstract class Conta implements Tributavel {

    private final String numero;
    private final String titular;
    private BigDecimal saldo;
    private final List<Movimentacao> movimentacoes = new ArrayList<>();

    protected Conta(String numero, String titular, BigDecimal saldoInicial) {
        this.numero = Validacoes.exigirTextoObrigatorio(numero, "Número da conta");
        this.titular = Validacoes.exigirTextoObrigatorio(titular, "Titular");
        this.saldo = Validacoes.exigirValorNaoNegativo(saldoInicial, "Saldo inicial");
        if (this.saldo.compareTo(BigDecimal.ZERO) > 0) {
            registrarMovimentacao(TipoMovimentacao.ABERTURA, this.saldo, "Saldo inicial");
        }
    }

    public String getNumero() {
        return numero;
    }

    public String getTitular() {
        return titular;
    }

    public BigDecimal getSaldo() {
        return saldo;
    }

    public List<Movimentacao> getMovimentacoes() {
        return Collections.unmodifiableList(movimentacoes);
    }

    /**
     * Realiza um depósito na conta.
     *
     * @param valor valor positivo a depositar
     * @return saldo atualizado após o depósito
     */
    public BigDecimal depositar(BigDecimal valor) {
        return creditarInterno(valor, TipoMovimentacao.DEPOSITO, "Depósito em conta");
    }

    /**
     * Realiza um saque na conta, validando disponibilidade de saldo.
     *
     * @param valor valor positivo a sacar
     * @return saldo atualizado após o saque
     */
    public BigDecimal sacar(BigDecimal valor) {
        return debitarInterno(valor, TipoMovimentacao.SAQUE, "Saque em conta");
    }

    /**
     * Transfere um valor desta conta para outra conta de forma atômica.
     *
     * @param destino conta de destino distinta da origem
     * @param valor valor positivo a transferir
     */
    public void transferirPara(Conta destino, BigDecimal valor) {
        if (destino == null) {
            throw new OperacaoBancariaException("Conta de destino é obrigatória.");
        }
        if (this.numero.equals(destino.getNumero())) {
            throw new OperacaoBancariaException("Conta de origem e destino devem ser diferentes.");
        }
        BigDecimal valorNormalizado = Validacoes.exigirValorPositivo(valor, "Valor da transferência");
        if (valorNormalizado.compareTo(saldo) > 0) {
            throw new OperacaoBancariaException("Saldo insuficiente para transferência.");
        }

        // Todas as validações ocorrem antes de qualquer alteração de estado.
        debitarInterno(valorNormalizado, TipoMovimentacao.TRANSFERENCIA_SAIDA,
                "Para conta " + destino.getNumero());
        destino.creditarInterno(valorNormalizado, TipoMovimentacao.TRANSFERENCIA_ENTRADA,
                "Da conta " + this.numero);
    }

    protected BigDecimal creditarInterno(BigDecimal valor, TipoMovimentacao tipo, String descricao) {
        BigDecimal valorNormalizado = Validacoes.exigirValorPositivo(valor, "Valor");
        saldo = saldo.add(valorNormalizado);
        registrarMovimentacao(tipo, valorNormalizado, descricao);
        return saldo;
    }

    protected BigDecimal debitarInterno(BigDecimal valor, TipoMovimentacao tipo, String descricao) {
        BigDecimal valorNormalizado = Validacoes.exigirValorPositivo(valor, "Valor");
        if (valorNormalizado.compareTo(saldo) > 0) {
            throw new OperacaoBancariaException("Saldo insuficiente.");
        }
        saldo = saldo.subtract(valorNormalizado);
        registrarMovimentacao(tipo, valorNormalizado, descricao);
        return saldo;
    }

    private void registrarMovimentacao(TipoMovimentacao tipo, BigDecimal valor, String descricao) {
        movimentacoes.add(new Movimentacao(LocalDateTime.now(), tipo, valor, saldo, descricao));
    }

    /**
     * Calcula o tributo específico de acordo com o tipo de conta.
     */
    @Override
    public abstract BigDecimal calcularTributo();

    /**
     * Retorna o nome amigável do tipo da conta.
     */
    public abstract String getTipo();

    @Override
    public String toString() {
        return String.format("%s | %s | R$ %s", numero, titular, saldo.toPlainString());
    }
}
