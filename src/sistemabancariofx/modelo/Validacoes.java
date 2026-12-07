package sistemabancariofx.modelo;

import java.math.BigDecimal;
import java.math.RoundingMode;

/**
 * Utilitário interno de validação para invariantes do domínio bancário.
 */
final class Validacoes {

    private Validacoes() {
    }

    static String exigirTextoObrigatorio(String valor, String nomeCampo) {
        if (valor == null || valor.trim().isEmpty()) {
            throw new OperacaoBancariaException(nomeCampo + " é obrigatório.");
        }
        return valor.trim();
    }

    static BigDecimal exigirValorNaoNegativo(BigDecimal valor, String nomeCampo) {
        if (valor == null) {
            throw new OperacaoBancariaException(nomeCampo + " é obrigatório.");
        }
        BigDecimal normalizado = valor.setScale(2, RoundingMode.HALF_UP);
        if (normalizado.compareTo(BigDecimal.ZERO) < 0) {
            throw new OperacaoBancariaException(nomeCampo + " não pode ser negativo.");
        }
        return normalizado;
    }

    static BigDecimal exigirValorPositivo(BigDecimal valor, String nomeCampo) {
        if (valor == null) {
            throw new OperacaoBancariaException(nomeCampo + " é obrigatório.");
        }
        BigDecimal normalizado = valor.setScale(2, RoundingMode.HALF_UP);
        if (normalizado.compareTo(BigDecimal.ZERO) <= 0) {
            throw new OperacaoBancariaException(nomeCampo + " deve ser maior que zero.");
        }
        return normalizado;
    }

    static BigDecimal exigirTaxaNaoNegativa(BigDecimal taxa, String nomeCampo) {
        if (taxa == null) {
            throw new OperacaoBancariaException(nomeCampo + " é obrigatória.");
        }
        if (taxa.compareTo(BigDecimal.ZERO) < 0) {
            throw new OperacaoBancariaException(nomeCampo + " não pode ser negativa.");
        }
        return taxa;
    }
}
