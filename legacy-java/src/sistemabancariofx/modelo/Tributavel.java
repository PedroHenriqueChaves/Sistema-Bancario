package sistemabancariofx.modelo;

import java.math.BigDecimal;

/**
 * Contrato para entidades bancárias sujeitas ao cálculo de tributos.
 */
public interface Tributavel {

    /**
     * Calcula o valor do tributo devido no período.
     *
     * @return valor do tributo em reais, com duas casas decimais
     */
    BigDecimal calcularTributo();
}
