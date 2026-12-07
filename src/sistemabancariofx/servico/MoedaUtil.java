package sistemabancariofx.servico;

import sistemabancariofx.modelo.OperacaoBancariaException;

import java.math.BigDecimal;
import java.text.DecimalFormat;
import java.text.DecimalFormatSymbols;
import java.util.Locale;

/**
 * Utilitário para conversão e formatação segura de valores monetários e numéricos.
 */
public final class MoedaUtil {

    private static final Locale PT_BR = new Locale("pt", "BR");

    private MoedaUtil() {
    }

    public static BigDecimal parseDecimal(String texto, String nomeCampo) {
        if (texto == null || texto.trim().isEmpty()) {
            throw new OperacaoBancariaException(nomeCampo + " é obrigatório.");
        }
        String limpo = texto.trim().replace("R$", "").replace(" ", "");
        int ultimaVirgula = limpo.lastIndexOf(',');
        int ultimoPonto = limpo.lastIndexOf('.');

        if (ultimaVirgula >= 0 && ultimoPonto >= 0) {
            if (ultimaVirgula > ultimoPonto) {
                limpo = limpo.replace(".", "").replace(",", ".");
            } else {
                limpo = limpo.replace(",", "");
            }
        } else if (ultimaVirgula >= 0) {
            limpo = limpo.replace(",", ".");
        }

        try {
            return new BigDecimal(limpo);
        } catch (NumberFormatException ex) {
            throw new OperacaoBancariaException(nomeCampo + " inválido.");
        }
    }

    public static int parseInteiro(String texto, String nomeCampo) {
        if (texto == null || texto.trim().isEmpty()) {
            throw new OperacaoBancariaException(nomeCampo + " é obrigatório.");
        }
        try {
            return Integer.parseInt(texto.trim());
        } catch (NumberFormatException ex) {
            throw new OperacaoBancariaException(nomeCampo + " inválido.");
        }
    }

    public static String formatar(BigDecimal valor) {
        BigDecimal seguro = valor == null ? BigDecimal.ZERO : valor;
        DecimalFormatSymbols simbolos = new DecimalFormatSymbols(PT_BR);
        DecimalFormat formato = new DecimalFormat("#,##0.00", simbolos);
        return "R$ " + formato.format(seguro);
    }
}
