/* 1. Zdefiniować klasę FunkcjaLiniowa z dwoma publicznymi polami a i b (typ double) oraz publiczną metodę Wartosc(double x) zwracajaca ax + . W metodzie Main() utworzyć funkcję f(x) = 2x + 1 wypisać f(3).
 * 2. Zahermetyzować klasę: zmienić pola a i b na prywatne. Dodać publiczny konstruktor (double a, double b), oraz dwie publiczne właściwości tylko do odczytu A i B. Publiczna metoda Wartosc pozostaje bez zmian.
 * 3. Dodać publiczną metodę MiejsceZerowe() - zwracającą x0 = -b/a oraz publiczną metodę bool MaMiejsceZerowe() sprawdzającą, czy a != 0. W metodzie Main wywołać MiejsceZerowe() tylko wtedy, gdy MaMiejsceZerowe() zwróci true.
 * 4. Dodać dwie publiczne właściwości tylko do odczytu CzyRosnaca, CzyMalejaca - typ bool, zwracające wynik na podstawie znaku współczynnika a.
 * 5. Dodać dwie publiczne metody pozwalające znaleźć punkt przecięcia z inną prostą: bool Przecinajaca(FunkcjaLiniowa inna) - proste przecinają się, gdy nie są równoległe) oraz double XPrzeciecia(FunkcjaLiniowa inna). Współrzędną y należy obliczyć, podstawiając wynik do metody Wartosc. Działanie pokazać w metodzie Main dla f(x) = 2x + 1 i g(x) = -x+4.
 * 6. Dodać:
 *      a) przeciążony publiczny konstruktor 
 *      FunkcjaLiniowa(double b) tworzący funkcję stałą (a = 0) przez łańcuch.
 *      b) publiczny konstruktor kopiujący
 *      c) prywante statyczne pole zliczające liczbę utworzonych funkcji, odczytywane przez publiczną statyczna właściwość.
 */
class FunkcjaLiniowa
{
    private static int liczba = 0;
    private double a;
    private double b;
    public static int LiczbaFunkcji {  get { return liczba; } }
    public double A
    {
        get
        {
            return a;
        }
    }
    public double B
    {
        get
        {
            return b;
        }
    }
    public bool CzyRosnaca
    {
        get
        {
            return a > 0;
        }
    }

    public bool CzyMalejaca
    {
        get
        {
            return a < 0;
        }
    }

    public FunkcjaLiniowa(double a, double b)
    {
        this.a = a;
        this.b = b;
        liczba++;
    }

    public FunkcjaLiniowa(double b) : this(0, b) { }

    public FunkcjaLiniowa(FunkcjaLiniowa inna) : this(inna.a, inna.b) { }

    public double Wartosc(double x)
    {
        double wynik = a * x + b;
        return wynik;
    }

    public bool MaMiejsceZerowe()
    {
        if(a != 0)
        {
            return true;
        }
        return false;
    }

    public double MiejsceZerowe()
    {
        double mzero = -b / a;
        return mzero;
    }
    public bool Przecinajaca(FunkcjaLiniowa inna)
    {
        return a != inna.a;
    }
    public double XPrzeciecia(FunkcjaLiniowa inna)
    {
        return (inna.b - b) / (a - inna.a);
    }
}
class Program
{
    static void Main()
    {
        FunkcjaLiniowa f1 = new FunkcjaLiniowa(2, 1);
        Console.WriteLine($"f(3) = {f1.Wartosc(3)}");

        FunkcjaLiniowa f2 = new FunkcjaLiniowa(6, 12);

        if (f2.MaMiejsceZerowe())
        {
            Console.WriteLine($"x0 = {f2.MiejsceZerowe()}");
        }
        else
        {
            Console.WriteLine($"Funkcja stała - brak miejsca zerowego");
        }

        FunkcjaLiniowa g1 = new FunkcjaLiniowa(-1, 4);
        if (f1.Przecinajaca(g1))
        {
            double x = f1.XPrzeciecia(g1);
            double y = f1.Wartosc(x);

            Console.WriteLine($"Punkt przecięcia ({x}, {y})");
        }
        else
        {
            Console.WriteLine("Proste równoległe - brak przecięcia");
        }

        FunkcjaLiniowa kopia_f1 = new FunkcjaLiniowa(f1);
        FunkcjaLiniowa fstala = new FunkcjaLiniowa(6);

        Console.WriteLine($"Czy stała funkcja ma miejsca zerowe?: {fstala.MaMiejsceZerowe()}");
        Console.WriteLine($"Ile funkcji w programie?: {FunkcjaLiniowa.LiczbaFunkcji}");
    }
}