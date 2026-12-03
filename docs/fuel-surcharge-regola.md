# Fuel Surcharge — regola di calcolo da verificare

Documento per Autotrasporti Papagni · 3 dicembre 2026

Il nuovo sito calcola il Fuel Surcharge da solo, ogni mese, partendo dai prezzi ufficiali del gasolio
pubblicati dal Ministero. La regola l'abbiamo ricostruita dal testo del vecchio sito e dai valori
pubblicati dal 2011. Prima di metterla in linea vi chiediamo di confermarla punto per punto: le domande
sono nel paragrafo 5.

---

## 1. La regola in una riga

> **Il Fuel Surcharge di un mese è il 30% dell'aumento percentuale del prezzo del gasolio di due mesi
> prima rispetto al prezzo di riferimento di dicembre 2010.**

In formula:

```
FS(mese M) = 30% × ( P(M−2) / 1,28638 − 1 ) × 100
```

- risultato in percentuale, arrotondato a **2 decimali**;
- se il gasolio costa meno del riferimento, il risultato è negativo e il Fuel Surcharge vale **0,00%**
  (non diventa mai uno sconto).

## 2. I dati usati

| Voce | Cosa usiamo |
|---|---|
| **P(M−2)** | Prezzo **medio mensile nazionale** del **gasolio auto** al consumo (IVA e accise incluse), del mese che viene **due mesi prima** del mese di fatturazione. |
| **Fonte** | Ministero dell'Ambiente e della Sicurezza Energetica (MASE), open data dei prezzi medi mensili dei carburanti: [pagina dei prezzi mensili](https://sisen.mase.gov.it/dgsaie/prezzi-mensili-carburanti) · [CSV del gasolio auto scaricato dal sito](https://sisen.mase.gov.it/dgsaie/api/v1/monthly-prices/2/export?format=CSV&lang=it) (colonna PREZZO, prodotto «Gasolio auto»). Il Ministero pubblica il dato in €/1000 litri (es. «2.246,69»): noi lo dividiamo per 1000. |
| **Riferimento 1,28638 €/l** | La media mensile MASE del gasolio auto di **dicembre 2010** (1.286,38 €/1000 l): è il «31/12/2010» citato dal vecchio sito. |
| **Quota 30%** | La parte dell'aumento del gasolio che diventa supplemento. |

## 3. Un esempio passo per passo — dicembre 2026

1. Mese di fatturazione: **dicembre 2026** → mese del prezzo: **ottobre 2026** (due mesi prima).
2. Prezzo medio MASE del gasolio auto, ottobre 2026: 2.246,69 €/1000 l = **2,24669 €/l**.
3. Aumento rispetto al riferimento: 2,24669 / 1,28638 − 1 = 0,74652 → **+74,65%**.
4. Supplemento: 30% × 74,65% = 22,396% → **22,40%**.

Un caso sotto il riferimento — aprile 2016: prezzo di febbraio 2016 = 1,19242 €/l, più basso di
1,28638 → risultato negativo → **0,00%**.

## 4. Come si comporta il sito

- **Calcolo automatico.** Ogni mattina alle 7 il sito scarica i prezzi del Ministero e calcola i mesi
  nuovi. Con il prezzo di ottobre si conosce il valore di dicembre, con quello di novembre il valore di
  gennaio, e così via.
- **Quando esce il valore nuovo.** Dipende da quando il Ministero pubblica la media del mese appena
  chiuso (di solito nei primi giorni del mese dopo). Il valore di gennaio, per esempio, esce quando il
  Ministero pubblica la media di novembre, cioè a dicembre. Oggi (3 dicembre) l'ultimo prezzo
  disponibile è quello di ottobre, quindi l'ultimo valore pubblicato è dicembre 2026.
- **Un mese iniziato non cambia più.** Se il Ministero rivede un prezzo già pubblicato, il sito
  ricalcola solo i mesi non ancora cominciati: un valore già in fattura resta com'è.
- **Correzione manuale.** Dal pannello di amministrazione potete sostituire il valore calcolato di un
  mese con un altro, scrivendo il motivo. Sul sito va il valore corretto; la formula resta salvata
  accanto, per confronto.

## 5. Da confermare

Rispondete pure a margine di ogni punto.

1. **Prezzo di riferimento.** Il «31/12/2010» è la **media mensile di dicembre 2010** (1,28638 €/l)? Oppure
   un altro dato (prezzo di un giorno o di una settimana, altra fonte)? Con la media mensile i valori
   pubblicati dal 2011 tornano quasi tutti al centesimo, per questo l'abbiamo scelta.
2. **Tipo di prezzo.** Prezzo **al consumo, tasse incluse** (IVA e accise)? Non il prezzo netto né
   quello «extra-rete» o all'ingrosso?
3. **Quota del 30%.** È ancora il 30%? È mai cambiata dal 2011?
4. **Sfasamento di due mesi.** Il valore di un mese usa sempre il prezzo di **due mesi prima**?
5. **Arrotondamento.** Due decimali, arrotondamento normale (da 5 in su si arrotonda per eccesso)?
6. **Pavimento a zero.** Quando il gasolio scende sotto il riferimento il supplemento è **0,00%** e non
   negativo?
7. **Si applica a cosa.** Il sito dice: «Si applica alle sole voci di trasporto. Ogni valore è pubblicato
   con almeno un mese di anticipo.» Le due frasi sono giuste? Sulla seconda vedi il punto 4 del
   paragrafo precedente: oggi il valore esce qualche settimana prima del mese, non sempre un mese
   intero.
8. **Mesi in cui il valore pubblicato era diverso dalla formula** (paragrafo 6). Per ognuno: va bene
   tenere il valore pubblicato?
9. **Mesi mai pubblicati** (paragrafo 7). Li abbiamo riempiti con la formula: corrispondono a quello
   che avete fatturato?

## 6. Dove il vecchio sito e la formula non coincidono

Dei **159 mesi** pubblicati sul vecchio sito tra aprile 2011 e oggi, **131 coincidono al centesimo**
con la formula.

**22 mesi differiscono di 1–3 centesimi.** Probabilmente arrotondamenti o un prezzo del Ministero
rivisto dopo la pubblicazione. Per questi sul sito resta il valore della formula, perché la differenza
è trascurabile — ditecelo se preferite il valore pubblicato:

> nov 2011 · mar 2012 · mag 2012 · mag 2013 · dic 2013 · mar 2014 · mar 2015 · apr 2017 · lug 2017 ·
> nov 2017 · gen 2018 · apr 2018 · giu 2018 · lug 2018 · nov 2018 · nov 2019 · feb 2022 · mar 2023 ·
> giu 2023 · lug 2025 · dic 2025 · giu 2026

**6 mesi differiscono di più.** Per questi il sito mostra il **valore pubblicato** (registrato come
correzione manuale), ma vi chiediamo di confermarlo:

| Mese | Pubblicato | Formula | Differenza | Nota |
|---|---:|---:|---:|---|
| Settembre 2011 | 3,71% | 3,82% | −0,11 | |
| Febbraio 2012 | 7,54% | 8,05% | −0,51 | |
| Marzo 2016 | 0,52% | 0,00% | +0,52 | prezzo sotto il riferimento: per la formula è zero |
| Marzo 2017 | 2,46% | 2,61% | −0,15 | |
| Febbraio 2023 | 9,83% | 10,28% | −0,45 | |
| **Agosto 2026** | **16,56%** | **15,56%** | **+1,00** | differenza di esattamente un punto: **possibile refuso**. Cosa è stato fatturato? |

## 7. Mesi che il vecchio sito non aveva

Questi mesi mancavano sul vecchio sito, oppure erano rimasti a 0,00 senza aggiornamento. Li abbiamo
calcolati con la formula. Verificate che corrispondano a quanto fatturato.

| Periodo | Valori calcolati |
|---|---|
| Dicembre 2012 | 10,71 |
| Agosto 2016 – gennaio 2017 (sul vecchio sito a 0,00) | ago 0,76 · set 0,47 · ott 0,04 · nov 0,33 · dic 0,81 · gen 0,95 |
| Luglio 2020 – febbraio 2021 | lug 0,00 · ago 0,00 · set 0,07 · ott 0,00 · nov 0,00 · dic 0,00 · gen 0,00 · feb 0,33 |
| Ottobre – dicembre 2023 | ott 12,76 · nov 14,57 · dic 14,09 |
| 2024 | gen 12,11 · feb 10,56 · mar 10,66 · apr 12,31 · mag 11,93 · giu 11,93 · lug 10,54 · ago 9,90 · set 10,61 · ott 9,49 · nov 8,08 · dic 8,10 |

Aprile – luglio 2016 erano a 0,00 sul vecchio sito e restano a 0,00 anche con la formula (gasolio
sotto il riferimento).
