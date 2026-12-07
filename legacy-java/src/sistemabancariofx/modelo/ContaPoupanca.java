package sistemabancariofx.modelo;

import java.math.BigDecimal;
import java.math.RoundingMode;

/**
 * Conta poupança com rendimento periódico e incidência de IOF sobre o rendimento calculado.
 */
public class ContaPoupanca extends Conta {

    private static final BigDecimal ALIQUOTA_IOF = new BigDecimal("0.0038");

    private final BigDecimal taxaRendimento;
    private final int diaAniversario;

    public ContaPoupanca(String numero, String titular,
                         BigDecimal saldoInicial, BigDecimal taxaRendimento, int diaAniversario) {
        super(numero, titular, saldoInicial);
        this.taxaRendimento = Validacoes.exigirTaxaNaoNegativa(taxaRendimento, "Taxa de rendimento");
        if (diaAniversario < 1 || diaAniversario > 28) {
            throw new OperacaoBancariaException("Dia de aniversário deve estar entre 1 e 28.");
        }
        this.diaAniversario = diaAniversario;
    }

    /**
     * Calcula e aplica o rendimento sobre o saldo atual.
     *
     * @return valor dos juros efetivamente creditados
     */
    public BigDecimal renderJuros() {
        BigDecimal juros = getSaldo().multiply(taxaRendimento).setScale(2, RoundingMode.HALF_UP);
        if (juros.compareTo(BigDecimal.ZERO) > 0) {
            creditarInterno(juros, TipoMovimentacao.RENDIMENTO, "Rendimento mensal aplicado");
        }
        return juros;
    }

    public BigDecimal getTaxaRendimento() {
        return taxaRendimento;
    }

    public int getDiaAniversario() {
        return diaAniversario;
    }

    @Override
    public BigDecimal calcularTributo() {
        return getSaldo()
                .multiply(taxaRendimento)
                .multiply(ALIQUOTA_IOF)
                .setScale(2, RoundingMode.HALF_UP);
    }

    @Override
    public String getTipo() {
        return "Poupança";
    }
}
